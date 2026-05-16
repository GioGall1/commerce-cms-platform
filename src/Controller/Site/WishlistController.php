<?php
declare(strict_types=1);

namespace App\Controller\Site;


use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Product;
use App\Service\Site\CartService;
use App\Service\Site\ProductService;
use App\Service\Site\WishlistService;
use Doctrine\Persistence\ManagerRegistry;
use Exception;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * Контроллер: Wishlist \ Избранное
 */
#[Route('/wishlist', name: 'site_wishlist_')]
class WishlistController extends SiteBaseController
{
    private readonly WishlistService $wishlistService;

    public function __construct(
        ManagerRegistry $managerRegistry,
        RequestStack    $requestStack,
        CartService     $cartService,
        private readonly ProductService  $productService,
        Security        $security,
        WishlistService $wishlistService,
        FormFactoryInterface $formFactory,
    )
    {
        parent::__construct($managerRegistry, $requestStack, $security, $cartService, $wishlistService, $formFactory);
        $this->wishlistService = $wishlistService;

        $this->addTemplateVars(
            [
                'controller_name' => 'ProductController',
            ]
        );
    }

    /**
     * Страница: Список желаемого
     */
    #[Route('/', name: 'index')]
    public function wishlist(): Response
    {
        return $this->render('site/account-wishlist.html.twig', $this->getTemplateVars());
    }

    /**
     * Действие: Добавить товар в Wishlist
     *
     * @throws Exception
     */
    #[Route('/add/{productId}', name: 'add')]
    public function addProductInWishlist(int $productId): JsonResponse
    {
        $wishlist = $this->wishlistService->getUserWishlist();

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

        if ($wishlist->getWishlistItems()->contains($product)) {
            $this->wishlistService->removeProductToWishlist($product, $wishlist);
        } else {
            $this->wishlistService->addProductToWishlist($product, $wishlist);
        }

        $response = new ActionSuccessResponse();
        $response->numProductsInWishlist = count($wishlist->getWishlistItems());

        return $this->json(json_encode($response, JSON_THROW_ON_ERROR));
    }
}