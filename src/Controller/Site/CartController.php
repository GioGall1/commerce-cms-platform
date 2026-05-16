<?php
declare(strict_types=1);

namespace App\Controller\Site;

use Symfony\Bundle\SecurityBundle\Security;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Dto\Response\RemoveProductFromCartResponse;
use App\Dto\Response\Site\Common\SiteCreateOrderProductCommon;
use App\Dto\Response\Site\SiteCreateOrderResponse;
use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\Coupon;
use App\Entity\GiftInOrder;
use App\Entity\Order;
use App\Entity\OrderGift;
use App\Entity\OrderItem;
use App\Entity\Product;
use App\Event\OrderCreatedEvent;
use App\Service\Site\CartService;
use App\Service\Site\WishlistService;
use DateTimeImmutable;
use Doctrine\Common\Collections\Collection;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер корзины и оформления заказа
 */
#[Route('/cart', name: 'site_cart_')]
class CartController extends SiteBaseController
{
    private readonly ObjectManager $entityManager;

    public function __construct
    (
        ManagerRegistry $managerRegistry,
        CartService     $cartService,
        RequestStack    $requestStack,
        Security        $security,
        private readonly EventDispatcherInterface $eventDispatcher,
        WishlistService  $wishlistService,
        FormFactoryInterface $formFactory,
    )
    {
        parent::__construct($managerRegistry, $requestStack, $security, $cartService, $wishlistService, $formFactory);
        $this->entityManager = $managerRegistry->getManager();

        $this->addTemplateVars(
            [
                'controller_name' => 'SiteCartController',
            ]
        );
    }


    /**
     * Страница: Корзина покупок
     *
     *
     */
    #[Route('/', name: 'index')]
    public function cartPage() : Response
    {
        // получаем активные акции
        /** @var GiftInOrder[]|Collection $giftInOrderPromotions */
        $giftInOrderPromotions = $this->entityManager->getRepository(GiftInOrder::class)->findBy([
            'isActive' => true,
        ]);
        $availableGifts = [];
        if (count($giftInOrderPromotions) > 0)
        {
            // доступные подарки
            if ($this->cartTotalPrice > 0) {
                foreach ($giftInOrderPromotions as $giftInOrderPromotion) {

                    if (empty($giftInOrderPromotion->getOrderAmountFrom()) && empty($giftInOrderPromotion->getOrderAmountTo())) {
                        $availableGifts = [...$availableGifts, ...$giftInOrderPromotion->getGifts()->getValues()];
                    }

                    if (empty($giftInOrderPromotion->getOrderAmountFrom()) || $giftInOrderPromotion->getOrderAmountFrom() <= $this->cartTotalPrice )
                    {
                        if (empty($giftInOrderPromotion->getOrderAmountTo()) || $giftInOrderPromotion->getOrderAmountTo() >= $this->cartTotalPrice) {
                            $availableGifts = [...$availableGifts, ...$giftInOrderPromotion->getGifts()->getValues()];
                        }
                    }
                }
            }
        }
        $_availableGifts = [];
        foreach ($availableGifts as $availableGift) {
            $_availableGifts[$availableGift->getId()] = $availableGift;
        }
        $cart = $this->cartService->getUserCurrentCart();
        $cartCalcResponse = $this->cartService->calc($cart);
        $this->addTemplateVars(
            [
                'availableGifts' => $_availableGifts,
                'totalCartItemsPriceAfterAllDiscount' => $cartCalcResponse->totalCartItemsPriceAfterAllDiscount,
            ]
        );
        return $this->render('site/cart/cart.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Оформления заказа
     *
     *
     */
    #[Route('/checkout', name: 'checkout')]
    public function checkOut() : Response
    {
        $cart = $this->cartService->getUserCurrentCart();
        if ($cart->getCountProductInCart() == 0) {
            return $this->redirectToRoute('site_cart_index');
        }
        $cartCalcResponse = $this->cartService->calc($cart);
        $this->addTemplateVars(
            [
                'cart' => $cart,
                'totalCartItemsPriceAfterAllDiscount' => $cartCalcResponse->totalCartItemsPriceAfterAllDiscount,
            ]
        );
        return $this->render('site/cart/checkout.html.twig', $this->getTemplateVars());
    }


    /**
     * Действие: Добавить товар в корзину
     *
     * @throws Exception
     */
    #[Route('/addProduct/{productId}', name: 'add_to_cart')]
    public function addToCart(int $productId, Request $request): JsonResponse
    {
        // todo: Вынести в DTO:  AddCartRequest, добавить валидацию через формы
        $requestContent = json_decode($request->getContent(), null, 512, JSON_THROW_ON_ERROR);
        $quantity       = $requestContent->quantity ?? 1;

        $cart = $this->cartService->getUserCurrentCart();


        /** @var  Product $product */
        $product = $this->managerRegistry->getRepository(Product::class)->findOneBy(
            [
                'id'                   => $productId,
                'isActive'             => true,
                'availableForPurchase' => true,
            ]
        );

        if (empty($product)) {
            throw new Exception('Not found');
        }

        $response                    = $this->cartService->addItemToCart($cart, $product, $quantity);
        $response->status            = 200;
        $response->product->name     = $product->getName();
        $response->product->price    = $product->getCurrentPrice();
        $response->product->oldPrice = $product->getPrice(); // todo: переименовать oldPrice в discountedPrice
        $response->quantity          = $quantity;
        $response->cartTotalPrice    = $this->cartService->getCartTotalPrice($cart);

        if (count($product->getProductImages()) > 0) {
            $response->product->photo = $product->getProductImages()->first()->getName();
        } else {
            $response->product->photo = '';
        }

        return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
    }


    /**
     * Действие: Добавить подарок к заказу
     *
     * @throws Exception
     */
    #[Route('/addGift/{giftId}', name: 'add_gift_to_cart')]
    public function addGiftToCart(int $giftId): JsonResponse
    {
        $cart = $this->cartService->getUserCurrentCart();

        /** @var  Product $product */
        $product = $this->managerRegistry->getRepository(Product::class)->findOneBy(
            [
                'id'       => $giftId,
                'isActive' => true,
            ]
        );

        if (empty($product)) {
            $response = new ActionFailedResponse();
            $response->message = 'Подарок не найден.';
            $response->isOk = false;

            return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
        }

        if (empty($product->getGiftPromotions())) {
            $response = new ActionFailedResponse();
            $response->message = 'Подарок недоступен.';
            $response->isOk = false;

            return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
        }

        /** @var CartItem $cartItem */
        $cartItem = $cart->getCartItemByProduct($product);
        if (!empty($cartItem)) {
            if ($cartItem->isGift()) {
                $response = new ActionFailedResponse();
                $response->message = 'Подарок уже добавлен.';
                $response->isOk = false;

                return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
            }
        }

        $giftPromotionStatus = false;
        /** @var GiftInOrder $giftPromotion */
        foreach ($product->getGiftPromotions() as $giftPromotion) {
            if ($giftPromotion->getIsActive() == true) {
                $giftPromotionStatus = $giftPromotion->getIsActive();
            }
        }

        if ($giftPromotionStatus === false) {
            throw new Exception('Акция "Подарок при заказе" недоступна.');
        }

        $response                    = $this->cartService->addItemToCart($cart, $product, 1, true);
        $response->status            = 200;
        $response->isOk              = true;
        $response->product->name     = $product->getName();
        $response->product->price    = $product->getCurrentPrice();
        $response->product->oldPrice = $product->getPrice();
        $response->cartTotalPrice    = $this->cartService->getCartTotalPrice($cart);

        if (count($product->getProductImages()) > 0) {
            $response->product->photo = $product->getProductImages()->first()->getName();
        } else {
            $response->product->photo = '';
        }

        return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
    }


    /**
     * Действие: Добавить промокод
     *
     * @throws Exception
     */
    #[Route('/addCoupon/{couponCode}', name: 'add_coupon')]
    public function addCoupon(string $couponCode): JsonResponse
    {
        /** @var Coupon $coupon */
        $coupon = $this->entityManager->getRepository(Coupon::class)->findOneBy(
            [
                'code' => $couponCode
            ]
        );

        if (empty($coupon) || !$coupon->getIsActive()) {
            $response          = new ActionFailedResponse();
            $response->message = 'Недействительный код купона.';

            return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
        }

        $currentDateTime = new DateTimeImmutable();
        if (
            (!empty($coupon->getStartDateTime()) && $coupon->getStartDateTime() > $currentDateTime)
            || (!empty($coupon->getEndDateTime()) && $coupon->getEndDateTime() < $currentDateTime)
        ) {
            $response          = new ActionFailedResponse();
            $response->message = 'Срок действия купона истек.';

            return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
        }

        $cart = $this->cartService->getUserCurrentCart();
        $cart->setCoupon($coupon);

        $this->entityManager->persist($cart);
        $this->entityManager->flush();

        $response = new ActionSuccessResponse();
        $response->message = 'Купон успешно применен.';
        $response->isOk = true;

        return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
    }


    /**
     * Действие: Пересчитать корзину
     *
     * @throws Exception
     */
    #[Route('/calc', name: 'calc')]
    public function calcCart() : JsonResponse
    {
        $cart = $this->cartService->getUserCurrentCart();
        $response = $this->cartService->calc($cart);
        return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
    }


    /**
     * Действие: Удалить товар из корзины
     */
    #[Route('/removeProduct/{productId}', name: 'remove_from_cart')]
    public function removeProductFromCart(int $productId): JsonResponse
    {
        $cart = $this->cartService->getUserCurrentCart();

        if ($cart->getCountProductInCart() < 1) {
            return $this->json(json_encode('cart not found'));
        }

        /** @var  Product $product */
        $product = $this->managerRegistry->getRepository(Product::class)->findOneBy(
            [
                'id' => $productId,
            ]
        );

        /** @var CartItem $cartItem */
        $cartItem = $cart->getCartItemByProduct($product);

        $response = new RemoveProductFromCartResponse();

        if (!empty($cartItem)) {
            $cart->removeCartItem($cartItem);
            $this->entityManager->remove($cartItem);
            $this->entityManager->persist($cart);
            $this->entityManager->flush();

            $response->status         = 200;
            $response->productRemoved = true;

        } else {
            $response->status         = 400;
            $response->productRemoved = false;
        }

        $response->cartTotalPrice     = $this->cartService->getCartTotalPrice($cart);
        $response->totalProductsInCar = $cart->getCountProductInCart();

        return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
    }


    /**
     * Действие: Изменить кол-во товара в корзине
     *
     *
     */
    #[Route('/change-item-qty/{productId}', name: 'change_qty_item')]
    public function changeQtyItem(int $productId, Request $request): JsonResponse
    {
        $cart = $this->cartService->getUserCurrentCart();

        $product = $this->managerRegistry->getRepository(Product::class)->findOneBy(
            [
                'id' => $productId,
            ]
        );

        /** @var CartItem $cartCartItem */
        $cartItem = $cart->getCartItemByProduct($product);

        /** todo: нужен рефакторинг */
        if (empty($cart) || empty($cartItem)) {
            $response = new ActionFailedResponse();

            return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
        }

        $requestContent = json_decode($request->getContent(), null, 512, JSON_THROW_ON_ERROR);
        $quantity       = $requestContent->quantity ?? 1;

        if ($quantity > 0) {
            $cartItem->setQuantity($quantity);
        }

        $this->entityManager->persist($cartItem);
        $this->entityManager->persist($cart);
        $this->entityManager->flush();

        /**
         * Todo: вынести в отдельный Response
         */
        $response = new ActionSuccessResponse();
        $response->cartTotalPrice = $this->cartService->getCartTotalPrice($cart);
        $response->cartItemTotalPrice = $cartItem->getQuantity() * $cartItem->getProduct()->getCurrentPrice();

        return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
    }


    /**
     * Действие: Оформить заказ
     *
     *
     */
    #[Route('/createOrder/{cartId}', name: 'create_order')]
    public function createOrder(string $cartId, Request $request): JsonResponse
    {
        $cart = $this->cartService->getUserCurrentCart();

        parse_str($request->getContent(), $postParameters);

        // ToDO: ВАЛИДАЦИЯ!
        $order = new Order();
        $order->setAdress($postParameters['adress']);
        $order->setComment($postParameters['orderComment']);
        $order->setEmail($postParameters['email']);
        $order->setFio($postParameters['fio']);
        $order->setPhone($postParameters['phone']);
        $order->setDeliveryType($postParameters['deliveryType']);
        $order->setPaymentType($postParameters['paymentType']);
        $order->setStatus(Order::STATUS_NEW);
        $order->setShippingCost((int) $postParameters['shippingCost']);

        if (!empty($cart->getCoupon())) {
            $order->setCoupon($cart->getCoupon());
            $order->setDiscountType($cart->getCoupon()->getDiscountType());
            $order->setDiscountAmount($cart->getCoupon()->getDiscountAmount());
        }

        // Код пункта самовывоза
        $chosenPost = $postParameters['chosenPost'] ?? '';
        $order->setChosenPost($chosenPost);


        /** @var CartItem[] $cartItems */
        $cartItems = $cart->getCartItem();


        foreach ($cartItems as $cartItem) {
            $product = $cartItem->getProduct();

            if ($cartItem->isGift()) {
                $orderGift = new OrderGift();
                $orderGift->setName($product->getName());
                $orderGift->setQuantity(1);
                $orderGift->setProduct($product);
                $orderGift->setOrder($order);

                $order->addGift($orderGift);
            } else {
                $orderItem = new OrderItem();
                $orderItem->setQuantity($cartItem->getQuantity());
                $orderItem->setProduct($product);
                $orderItem->setName($product->getName());
                $orderItem->setPrice($product->getPrice());
                $orderItem->setDiscountedPrice($product->getDiscountedPrice());
                $orderItem->setPurchasePrice($product->getCurrentPrice());
                $orderItem->setCustomerOrder($order);

                $order->addOrderItem($orderItem);
            }

        }

        $cartCalc = $this->cartService->calc($cart);
        $order->setTotalPrice($cartCalc->totalCartItemsPriceAfterAllDiscount);

        try {
            $this->entityManager->persist($order);
            $this->entityManager->flush();
        } catch (Exception $e) {
            return $this->json(json_encode($e->getMessage(), JSON_THROW_ON_ERROR));
        }

        $cart->setStatus(Cart::STATUS_IN_ORDER);

        $orderCreatedEvent = new OrderCreatedEvent($order);
        $this->eventDispatcher->dispatch($orderCreatedEvent, OrderCreatedEvent::NAME);


        // Сохраняем заказ в БД
        $this->entityManager->persist($cart);
        $this->entityManager->flush();


        $response = new SiteCreateOrderResponse();

        $response->orderId = $order->getId();
        $response->isOk         = true;
        $response->shippingCost = $order->getShippingCost();
        $response->revenue      = $order->getShippingCost() + $order->getTotalPrice();


        foreach ($order->getOrderItems() as $orderItem) {
            $siteCreateOrderProductCommon = new SiteCreateOrderProductCommon();
            $siteCreateOrderProductCommon->category = $orderItem->getProduct()->getCategory()->getName();
            $siteCreateOrderProductCommon->id       = $orderItem->getProduct()->getId();
            $siteCreateOrderProductCommon->brand    = $orderItem->getProduct()->getBrand()->getName();
            $siteCreateOrderProductCommon->price    = $orderItem->getPrice();
            $siteCreateOrderProductCommon->name     = $orderItem->getProduct()->getName();
            $siteCreateOrderProductCommon->quantity = $orderItem->getQuantity();

            $response->products[] = $siteCreateOrderProductCommon;
        }

        return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
    }


    /**
     * Действие: Очистить корзину (удалить все товары из корзины)
     *
     *
     */
    #[Route('/clear', name: 'clear')]
    public function clear() : RedirectResponse
    {
        $cart = $this->cartService->getUserCurrentCart();
        $this->cartService->clear($cart);
        return $this->redirectToRoute('site_page_index');
    }
}
