<?php
declare(strict_types=1);

namespace App\Service\Site;


use Symfony\Bundle\SecurityBundle\Security;
use App\Dto\Response\ActionSuccessResponse;
use App\Dto\Response\AddToCartResponse;
use App\Dto\Response\Site\CartCalcResonse;
use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\Coupon;
use App\Entity\Product;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;
use Symfony\Component\HttpFoundation\RequestStack;


/**
 * Сервис Корзины
 */
class CartService
{

    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry,
        private readonly Security        $security,
        private readonly RequestStack    $requestStack,
    )
    {
        $this->entityManager   = $managerRegistry->getManager();
    }

    /**
     * Вернуть стоимость товаров в корзине
     *
     *
     */
    public function getCartTotalPrice(Cart $cart): ?int
    {
        $cartItems = $cart->getCartItem();

        if (count($cartItems) == 0) {
            return null;
        }

        $cartTotalPrice = 0;
        foreach ($cartItems as $cartItem) {
            if ($cartItem->isGift() === false) {
                $cartTotalPrice = $cartTotalPrice + ( $cartItem->getProduct()->getCurrentPrice() * $cartItem->getQuantity());
            }
        }

        return $cartTotalPrice;
    }


    /**
     * Вернуть кол-во товаров в корзине
     *
     *
     */
    public function getNumProductsInCart(Cart $cart): int
    {
        $cartItems = $cart->getCartItem();

        $numProductInCar = 0;
        foreach ($cartItems as $cartItem) {
            $numProductInCar = $numProductInCar + $cartItem->getQuantity();
        }

        return $numProductInCar;
    }


    /**
     * Добавить товар в корзину
     *
     *
     */
    public function addItemToCart(Cart $cart, Product $product, int $quantity = 1, bool $isGift = false): AddToCartResponse
    {
        $response = new AddToCartResponse();

        try {
            /** @var CartItem $cartCartItem */
            $cartCartItem = $cart->getCartItemByProduct($product);

            // Удаляем подарки, если есть тк добавить можно только 1 подарок
            if($isGift) {
                foreach ($cart->getCartItem() as $cartItem) {
                    if ($cartItem->isGift()) {
                        $this->entityManager->remove($cartItem);
                    }
                }
            }

            if ($cartCartItem == false || $isGift ) {
                $cartItem = new CartItem();
                $cartItem->setCart($cart);
                $cartItem->setProduct($product);
                $cartItem->setQuantity($quantity);
                $cartItem->setIsGift($isGift);
                $cart->addCartItem($cartItem);
                $this->entityManager->persist($cartItem);

                $response->newProductInCart = true;
            } else {
                $response->newProductInCart = false;
                $quantity                   = $cartCartItem->getQuantity() + $quantity;
                $cartCartItem->setQuantity($quantity);
            }

            $this->entityManager->persist($cart);
            $this->entityManager->flush();
        } catch (Exception $e) {
            $response->status = 400;
            $response->error  = $e->getMessage(); // todo: убрать вывод ошибки (для прода?)
        }

        return $response;
    }


    /**
     * Очистить корзину
     *
     *
     */
    public function clear(Cart $cart): ActionSuccessResponse
    {
        if (count($cart->getCartItem()) > 0)
        {
            foreach ($cart->getCartItem() as $cartItem) {
                $cart->removeCartItem($cartItem);
                $this->entityManager->remove($cartItem);
            }

            $this->entityManager->persist($cart);
            $this->entityManager->flush();
        }


        $response = new ActionSuccessResponse();
        $response->message = 'Корзина очищена.';

        return $response;
    }


    /**
     * Вернуть текущую корзину покупателя
     */
    public function getUserCurrentCart() : Cart
    {
        $this->requestStack->getSession()->set('cartId', $this->requestStack->getSession()->getId());

        if (!empty($this->security->getUser())) {
            $cartId = $this->security->getUser()->getUserIdentifier();
        } else {
            /**
             * Почему сессия не стартует автоматически?
             */
            if (false === $this->requestStack->getSession()->isStarted()) {
                $this->requestStack->getSession()->start();
            }

            $cartId = $this->requestStack->getSession()->getId();
        }

        $cart = $this->managerRegistry->getRepository(Cart::class)->findOneBy(
            [
                'cart_id' => $cartId,
                'status'  => Cart::STATUS_NOT_COMPLETED,
            ]
        );

        if (empty($cart)) {
            // Todo: где сохраняется корзина????
            $cart = new Cart();
            $cart->setCartId($cartId);
        }

        return $cart;
    }


    /**
     * Пересчитать корзину
     *
     *
     */
    public function calc(Cart $cart): CartCalcResonse
    {
        $response = new CartCalcResonse();

        if ($cart->getCountProductInCart() == 0 ) {
            return $response;
        }


        $cartItemsTotalPrice = $this->getCartTotalPrice($cart);
        $response->totalCartItemsPrice = $cartItemsTotalPrice;

        $coupon = $cart->getCoupon();
        if (!empty($coupon)) {
            $response->totalCartItemsPriceAfterAllDiscount = (int) match ($coupon->getDiscountType()) {
                Coupon::DISCOUNT_TYPE_PERCENT  => (int) ($cartItemsTotalPrice - (($cartItemsTotalPrice / 100) * $coupon->getDiscountAmount())),
                Coupon::DISCOUNT_TYPE_CURRENCY => (int) $cartItemsTotalPrice - $coupon->getDiscountAmount(),
            };

            $response->totalDiscount = $coupon->getDiscountAmount();
            $response->discountSign = $coupon->getDiscountSign();
        }

        if ($response->totalCartItemsPriceAfterAllDiscount == 0) {
            $response->totalCartItemsPriceAfterAllDiscount = $cartItemsTotalPrice;
        }

        return $response;
    }


}



