<?php
declare(strict_types=1);

namespace App\Controller\Admin\Shop;

use App\Controller\Admin\AdminBaseController;
use App\Dto\Requests\Admin\ShopProductFilterRequest;
use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Product;
use App\Entity\Tag;
use App\Form\Admin\ShopSaveProductForm;
use App\Form\Admin\ShopProductChangeStatusForm;
use App\Form\Admin\ShopProductFilterForm;
use App\Form\Admin\ShopRemoveProductForm;
use App\Service\Admin\ProductService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер управления товарами
 */
#[Route('/admin/shop/products', name: 'admin_shop_products_')]
class AdminShopProductsController extends AdminBaseController
{

    private ProductService $productService;

    public function __construct(
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
        ProductService    $productService,
    )
    {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);

        $this->productService = $productService;

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminShopProductsController',
            ]
        );
    }

    /**
     * Страница: Список товаров
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $tags = $this->managerRegistry->getRepository(Tag::class)->findBy(
            [
                'isActive' => true,
            ]
        );

        $categories = $this->managerRegistry->getRepository(Category::class)->findBy(
            [
                'isPublished' => true,
            ]
        );

        $this->addTemplateVars(
            [
                'products'   =>  [],
                'tags'       =>  $tags,
                'categories' =>  $categories,
            ]
        );

        return $this->render('admin/shop/products/productsList.html.twig', $this->getTemplateVars());
    }


    /**
     * Добавление товара
     */
    #[Route('/add', name: 'add')]
    public function addProduct() : Response
    {
        $tags = $this->managerRegistry->getRepository(Tag::class)->findBy(
            [
                'isActive' => true,
            ]
        );
        $this->addTemplateVars(
            [
                'tags' => $tags,
            ]
        );
        return $this->render('admin/shop/products/addProduct.html.twig', $this->getTemplateVars());
    }

    /**
     * Страница: Список товаров из указанной категории
     */
    #[Route('/category/{categoryId}', name: 'category')]
    public function productsListByCategory(string $categoryId): Response
    {
        $category = $this->managerRegistry->getRepository(Category::class)->find($categoryId);
        $products = $this->managerRegistry->getRepository(Product::class)->findBy(
            [
                'category' => $category,
                'isDeleted' => false,
            ]
        );

        $this->addTemplateVars(
            [
                'products' => $products,
            ]
        );

        return $this->render('admin/shop/products/productsList.html.twig', $this->getTemplateVars());
    }

    /**
     * Страница: Список товаров указанного бренда
     */
    #[Route('/brand/{brandId}', name: 'brand')]
    public function productsListByBrand(string $brandId): Response
    {

        $request = new ShopProductFilterRequest();
        $request->brandIds = [$brandId];

        $response = $this->productService->filter($request);

        $this->addTemplateVars(
            [
                'products' => [],
            ]
        );

        return $this->render('admin/shop/products/productsList.html.twig', $this->getTemplateVars());
    }


    /**
     * Редактирование товара
     */
    #[Route('/edit/{productId}', name: 'edit')]
    public function editProduct(int $productId): Response
    {
        $product = $this->managerRegistry->getRepository(Product::class)->findOneBy(
            [
                'id' => $productId,
            ]
        );

        $tags = $this->managerRegistry->getRepository(Tag::class)->findBy(
            [
                'isActive' => true,
            ]
        );

        $this->addTemplateVars(
            [
                'product' => $product,
                'tags'    => $tags,
            ]
        );

        return $this->render('admin/shop/products/edit.html.twig', $this->getTemplateVars());
    }


    /**
     * Действие: Удаление товара
     */
    #[Route('/remove/{productId}', name: 'remove')]
    public function removeProduct(int $productId, Request $request): Response
    {
        return $this->process(
            $request,
            ProductService::class,
            'removeProduct',
            ShopRemoveProductForm::class,
        );
    }

    /**
     * Действие: Сохранить товар
     *
     *
     */
    #[Route('/save', name: 'save')]
    public function saveProduct(Request $request): Response
    {
        return $this->process(
            $request,
            ProductService::class,
            'saveProduct',
            ShopSaveProductForm::class,
        );
    }

    /**
     * Действие: Поменять статус
     */
    #[Route('/change-status', name: 'change_status')]
    public function changeStatus(Request $request): Response
    {
        return $this->process(
            $request,
            ProductService::class,
            'changeStatusIsActive',
            ShopProductChangeStatusForm::class,
        );
    }


    /**
     * Action: Вернуть товары по пользовательскому фильтру
     *
     * @param Request $request
     *
     * @return Response
     * @throws \JsonException
     */
    #[Route('/filtered-products', name: 'filtered')]
    public function getProductsByFilter(Request $request) : Response
    {
        return $this->process(
            $request,
            ProductService::class,
            'filter',
            ShopProductFilterForm::class,
        );
    }

}
