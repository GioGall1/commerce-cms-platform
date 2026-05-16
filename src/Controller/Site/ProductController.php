<?php
declare(strict_types=1);

namespace App\Controller\Site;

use Symfony\Bundle\SecurityBundle\Security;
use App\Dto\Requests\Site\ProductFilterRequest;
use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Product;
use App\Entity\Tag;
use App\Form\Site\ProductFilterForm;
use App\Repository\ProductRepository;
use App\Service\Site\CartService;
use App\Service\Site\ProductService;
use App\Service\Site\WishlistService;
use Doctrine\Persistence\ManagerRegistry;
use Exception;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер товаров
 */
#[Route('/', name: 'site_products_')]
class ProductController extends SiteBaseController
{
    public function __construct(
        ManagerRegistry $managerRegistry,
        RequestStack    $requestStack,
        CartService     $cartService,
        private readonly ProductService  $productService,
        Security        $security,
        WishlistService  $wishlistService,
        FormFactoryInterface $formFactory,
    )
    {
        parent::__construct($managerRegistry, $requestStack, $security, $cartService, $wishlistService, $formFactory);

        $this->addTemplateVars(
            [
                'controller_name' => 'ProductController',
            ]
        );
    }

    /**
     * Страница конкретного товара
     *
     *
     */
    #[Route('/product/{alias}', name: 'show')]
    public function product(string $alias, ProductRepository $productRepository): Response
    {
        /** @var Product $product */
        $product = $this->managerRegistry->getRepository(Product::class)->findOneBy(
            [
                'alias'                => $alias,
                'isActive'             => true,
                'availableForPurchase' => true,
                'isDeleted'            => false,
            ]
        );

        if (empty($product)) {
            throw $this->createNotFoundException('Запрашиваемый товар не найден или недоступен.');
        }

        $similarProducts = [];
        if (!empty($product->getTags())) {
            $similarProducts = $productRepository->getProductsByTags($product->getTags(),4);
        }


        $this->addTemplateVars(
            [
                'similarProducts' => $similarProducts,
                'product'         => $product,
            ]
        );

        return $this->render('site/products/product.html.twig', $this->getTemplateVars());
    }


    /**
     * Фильтр товаров
     *
     *
     * @throws Exception
     */
    #[Route('/products/filter', name: 'filter')]
    public function filter(Request $request): JsonResponse
    {
        $productsFilterRequest = $this->_getProductsFilterRequest($request);


        $response = $this->productService->filter($productsFilterRequest);
        unset($productsFilterRequest->page);

        $this->addTemplateVars(
            [
                'products'              => $response->products,
                'p'                     => $response->p, // paginator todo: отрефакторить
                'totalProducts'         => $response->totalProducts,
                'currentPage'           => $response->currentPage,
                'nextPage'              => $response->nextPage ?? null,
                'NumProductsOfPage'     => $response->totalShownProducts,
                'filter_params_for_url' => http_build_query($productsFilterRequest),
            ]
        );

        $response->html = $this->render('site/products/itemList.html.twig', $this->getTemplateVars())->getContent();
        $response->pagination = $this->render('site/utils/paginator.html.twig', $this->getTemplateVars())->getContent();

        // todo: нужен рефакторинг, сериализация кривая, поэтому делаем unset
        unset($response->products);

        $jsonResponse = $this->json($response);
        $cookie       = new Cookie('product_filter', http_build_query($productsFilterRequest));
        $jsonResponse->headers->setCookie($cookie);

        return $jsonResponse;
    }


    /**
     * Каталог: все товары
     *
     * @param Request $request - Объект запроса
     * todo: Отрефакторить
     *
     * @throws Exception
     */
    #[Route('/products', name: 'products')]
    public function products(Request $request): Response
    {
        $productsFilterRequest = $this->_getProductsFilterRequest($request);
        $response = $this->productService->filter($productsFilterRequest);
        // todo: рефакторинг
        unset($productsFilterRequest->page);

        $this->addTemplateVars(
            [
                'products'              => $response->products,
                'p'                     => $response->p, // paginator todo: отрефакторить
                'totalProducts'         => $response->totalProducts,
                'NumProductsOfPage'     => $response->totalShownProducts,
                'filter_params_for_url' => http_build_query($productsFilterRequest),
                'filter_params'         => $productsFilterRequest,
            ]
        );

        return $this->render('site/products/products.html.twig', $this->getTemplateVars());
    }




    /**
     * Вернуть запрос фильтра
     *
     *
     * @return mixed
     * @throws Exception
     */
    private function _getProductsFilterRequest(Request $request): ProductFilterRequest
    {
        $getParameters   = $request->query->all();
        $routeParameters = (array) $request->attributes->get('_route_params');

        if (!$request->isXMLHttpRequest()) {
            parse_str($request->getContent(), $postParameters);
        } else {
            $postParameters = (array) json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
        }
        $requestParameters = array_merge($getParameters, $postParameters, $routeParameters);


        $form = $this->createForm(ProductFilterForm::class);
        $form->submit($requestParameters);

        if (!$form->isValid()) {
            foreach ($form->getErrors() as $error) {
                var_dump($error->getMessage());
            }
            exit();
            throw new Exception('Form error');
        }

        return $form->getData();
    }

    /**
     * Товары из категории
     *
     *
     * @throws Exception
     */
    #[Route('/category/{alias}', name: 'category')]
    public function category(string $alias, Request $request): Response
    {
        /** @var Category $category */
        $category = $this->managerRegistry->getRepository(Category::class)->findOneBy(
            [
                'alias' => $alias,
            ]
        );

        if (empty($category)) {
            return $this->redirectToRoute('site_products_products');
        }

        $productsFilterRequest = $this->_getProductsFilterRequest($request);
        $productsFilterRequest->categoryIds = [$category->getId()];

        $response = $this->productService->filter($productsFilterRequest);
        // todo: рефакторинг
        unset($productsFilterRequest->page);


        $this->addTemplateVars(
            [
                'products'          => $response->products,
                'p'                 => $response->p, // paginator todo: отрефакторить
                'totalProducts'     => $response->totalProducts,
                'NumProductsOfPage' => $response->totalShownProducts,
                'currentCategory'   => $category,
                'filter_params_for_url' => http_build_query($productsFilterRequest),
                'filter_params'         => $productsFilterRequest,
            ]
        );

        $cookie = new Cookie('product_filter', http_build_query($productsFilterRequest));

        $response = $this->render('site/products/products.html.twig', $this->getTemplateVars());
        $response->headers->setCookie($cookie);

        return $response;
    }


    /**
     * Товары определенного бренда
     *
     * @param string  $alias
     * @param Request $request
     *
     * @return Response
     * @throws Exception
     */
    #[Route('/brand/{alias}', name: 'brand')]
    public function brand(string $alias, Request $request): Response
    {
        $brand = $this->managerRegistry->getRepository(Brand::class)->findOneBy(
            [
                'alias' => $alias,
            ]
        );

        if (empty($brand)) {
            return $this->redirectToRoute('site_products_products');
        }

        $productsFilterRequest = $this->_getProductsFilterRequest($request);
        $productsFilterRequest->brandIds = [$brand->getId()];
        $response = $this->productService->filter($productsFilterRequest);

        // todo: рефакторинг
        unset($productsFilterRequest->page);

        $this->addTemplateVars(
            [
                'products'          => $response->products,
                'p'                 => $response->p, // paginator todo: отрефакторить
                'currentBrand'      => $brand,
                'totalProducts'     => $response->totalProducts,
                'NumProductsOfPage' => $response->totalShownProducts,
                'filter_params_for_url' => http_build_query($productsFilterRequest),
                'filter_params'         => $productsFilterRequest,
                'brand'              => $brand,
            ]
        );

        return $this->render('site/products/brand.html.twig', $this->getTemplateVars());
    }


    /**
     * Товары с определенным тегом
     *
     *
     * @throws Exception
     */
    #[Route('/tag/{alias}', name: 'tag')]
    public function tag(string $alias, Request $request): Response
    {
        $tag = $this->managerRegistry->getRepository(Tag::class)->findOneBy(
            [
                'alias' => $alias,
            ]
        );

        if (empty($tag)) {
            return $this->redirectToRoute('site_products_products');
        }

        $productsFilterRequest = $this->_getProductsFilterRequest($request);
        $productsFilterRequest->tagIds = [$tag->getId()];

        $response = $this->productService->filter($productsFilterRequest);

        // todo: рефакторинг
        unset($productsFilterRequest->page);

        $this->addTemplateVars(
            [
                'products'          => $response->products,
                'p'                 => $response->p, // paginator todo: отрефакторить
                'NumProductsOfPage' => $response->totalShownProducts,
                'totalProducts'     => $response->totalProducts,
                'currentTag'        => $tag,
                'filter_params_for_url' => http_build_query($productsFilterRequest),
                'filter_params'         => $productsFilterRequest,
            ]
        );

        return $this->render('site/products/products.html.twig', $this->getTemplateVars());
    }


    /**
     * Фид для Яндекс.Маркета
     */
    #[Route('/feed/yandexmarket.yml', 'yandex_market_feed')]
    public function yandexFeed(): Response
    {
        $categories = $this->managerRegistry->getRepository(Category::class)->findBy(
            [
                'isPublished' => 1,
            ]
        );

        /** @var Product[] $products */
        $products = $this->managerRegistry->getRepository(Product::class)->findBy(
            [
                'isActive'             => true,
                'availableForPurchase' => true,
            ]
        );


        // Todo: отрефакторить это безобразие
        foreach ($products as $product) {
            if (!empty($product->getDescription())) {
                $product->setDescription(preg_replace("/&#?[a-z0-9]{2,8};/i","",  $product->getDescription()));
            }
        }

        // todo: где шаблон?
        return $this->render('site/feeds/yandex_market_feed.yml.twig', [
            'categories' => $categories,
            'products'   => $products,
        ]);
    }


}
