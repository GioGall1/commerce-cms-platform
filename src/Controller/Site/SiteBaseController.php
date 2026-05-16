<?php
declare(strict_types=1);

namespace App\Controller\Site;

use App\Entity\Brand;
use App\Entity\CartItem;
use App\Entity\Category;
use App\Entity\Tag;
use App\Entity\Ticker;
use App\Form\Site\SubscribeForm;
use App\Service\Site\CartService;
use App\Service\Site\WishlistService;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Contracts\Service\Attribute\Required;

/**
 * Базовый контроллер
 */
class SiteBaseController extends AbstractController
{
    /** @var array Переменные для передачи в шаблон */
    private array $templateVars = [];
    /** @var int|null Сумма товаров в корзине */
    public ?int $cartTotalPrice;

    /** @var int Кол-во товаров в корзине */
    public int $numProductsInCar;

    protected FormFactoryInterface $formFactory;

    /**
     * @param ManagerRegistry      $managerRegistry
     * @param RequestStack         $requestStack
     * @param Security             $security
     * @param CartService          $cartService
     * @param WishlistService      $wishlistService
     * @param FormFactoryInterface $formFactory
     *
     * @todo Рефакторинг схемы взаимодействия
     *
     */
    public function __construct(
        protected ManagerRegistry  $managerRegistry,
        RequestStack     $requestStack,
        Security         $security,
        public CartService      $cartService,
        WishlistService  $wishlistService,
        FormFactoryInterface $formFactory,
    )
    {
        $cart = $this->cartService->getUserCurrentCart();

        $cartTotalPrice    = 0;
        $cartTotalOldPrice = 0;

        if (!empty($cart)) {
            /** @var CartItem[] $cartItems */
            $cartItems      = $cart->getCartItem();
            $cartTotalPrice = $this->cartService->getCartTotalPrice($cart);
            foreach ($cartItems as $cartItem) {
                $cartTotalOldPrice = $cartTotalPrice + $cartItem->getProduct()->getCurrentPrice() * $cartItem->getQuantity();
            }
        } else {
            $cartItems = new ArrayCollection();
        }

        $this->cartTotalPrice =  $cartTotalPrice;
        $this->numProductsInCar = $this->cartService->getNumProductsInCart($cart);

        $this->addTemplateVars(
            [ 'cartItems'         => $cartItems,
              'cartTotalPrice'    => $cartTotalPrice,
              'cartTotalOldPrice' => $cartTotalOldPrice,
              'numProductsInCar' => $this->numProductsInCar,
            ]
        );
        //
        $categories = $this->managerRegistry->getRepository(Category::class)->findBy(
            [
                'isPublished' => 1,
            ]
        );

        $brands = $this->managerRegistry->getRepository(Brand::class)->findBy(
            [
                'isPublished' => 1,
            ]
        );

        $tags = $this->managerRegistry->getRepository(Tag::class)->findBy(
            [
                'isActive' => 1,
            ]
        );

        $currentDate = new DateTime();
        $tickers = $this->managerRegistry->getRepository(Ticker::class)->getActiveTickers($currentDate);

        $user = $security->getUser();

        $wishlist = $wishlistService->getUserWishlist();

        $subscribeForm = $formFactory->create(SubscribeForm::class);

        // Добавим глобальные переменные которые должны быть доступны во всех шаблонах
        $this->templateVars = $this->addTemplateVars([
            'categories' => $categories,
            'brands'     => $brands,
            'tags'       => $tags,
            'tickers'    => $tickers,
            'cart'       => $cart,
            'user'       => $user,
            'wishlist'   => $wishlist,
            'subscribeForm' => $subscribeForm->createView(),

        ]);
    }

    #[Required]
    public function setFormFactory(FormFactoryInterface $formFactory): void
    {
        $this->formFactory = $formFactory;
    }

    /**
     * Добавить переменные в шаблон
     *
     * @return array Возвращает массив всех переменных для передачи в шаблон
     */
    protected function addTemplateVars(array $templateVars): array
    {
        $this->templateVars = array_merge($this->templateVars, $templateVars);

        return $this->templateVars;
    }

    /**
     * Вернуть переменные шаблона
     *
     * @return array
     */
    protected function getTemplateVars(): array
    {
        return $this->templateVars;
    }

}
