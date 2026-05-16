<?php
declare(strict_types=1);

namespace App\Controller\Admin\Shop;

use App\Controller\Admin\AdminBaseController;
use App\Entity\ProductProperty;
use App\Form\Admin\ShopSaveProductPropertyForm;
use App\Service\Admin\ProductService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер управления свойствами товаров
 */
#[Route('/admin/shop/products/properties', name: 'admin_shop_products_properties_')]
class AdminShopProductsPropertiesController extends AdminBaseController
{

    public function __construct(
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
    )
    {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminShopProductsPropertiesController',
            ]
        );
    }

    /**
     * Страница: Список свойств товаров
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $productProperties = $this->managerRegistry->getRepository(ProductProperty::class)->findAll();

        $this->addTemplateVars(
            [
                'productProperties' => $productProperties,
            ]
        );

        return $this->render('admin/shop/products/properties/list.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Добавление свойства товара
     *
     *
     */
    #[Route('/add', name: 'add')]
    public function addProductProperty() : Response
    {
        return $this->render('admin/shop/products/properties/add.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Редактирование свойства товара
     *
     *
     */
    #[Route('/edit/{productPropertyId}', name: 'edit')]
    public function editProductProperty(int $productPropertyId): Response
    {
        $productProperty = $this->managerRegistry->getRepository(ProductProperty::class)->findOneBy(
            [
                'id' => $productPropertyId,
            ]
        );

        $this->addTemplateVars(
            [
                'productProperty' => $productProperty,
            ]
        );

        return $this->render('admin/shop/products/properties/edit.html.twig', $this->getTemplateVars());
    }


    /**
     * Действие: Удаление свойства товара
     */
    #[Route('/remove/{productPropertyId}', name: 'remove')]
    public function removeProduct(int $productPropertyId): Response
    {
        // todo: удаление бренда
        return $this->redirectToRoute('admin_shop_products_properties_index');
    }

    /**
     * Действие: Сохранить свойство товара
     *
     *
     */
    #[Route('/save', name: 'save')]
    public function saveProductProperty(Request $request): Response
    {
        return $this->process(
            $request,
            ProductService::class,
            'saveProductProperty',
            ShopSaveProductPropertyForm::class,
            'admin_shop_products_properties_index'
        );
    }
}
