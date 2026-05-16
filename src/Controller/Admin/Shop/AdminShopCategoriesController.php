<?php
declare(strict_types=1);

namespace App\Controller\Admin\Shop;

use App\Controller\Admin\AdminBaseController;
use App\Dto\Response\Api\Categories\ApiCategoryCommon;
use App\Dto\Response\Api\Categories\ApiGetCategoriesResponse;
use App\Entity\Category;
use App\Form\Admin\Categories\ShopCategoryChangeStatusForm;
use App\Form\Admin\ShopRemoveCategoryForm;
use App\Form\Admin\ShopSaveCategoryForm;
use App\Service\Admin\ShopService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер категорий товаров
 */
#[Route('/admin/shop/categories', name:'admin_shop_categories_')]
class AdminShopCategoriesController extends AdminBaseController
{
    private ObjectManager $entityManager;

    public function __construct
    (
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
    ) {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);
        $this->entityManager = $this->managerRegistry->getManager();

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminShopCategoriesController',
            ]
        );
    }

    /**
     * Страница: Список категорий
     */
    #[Route('/', name: 'list')]
    public function categoriesList() : Response
    {
        return $this->render('admin/shop/categories/list.html.twig', $this->getTemplateVars());
    }

    /**
     * Страница: Список категорий
     */
    #[Route('/api/categories/', name: 'ajax')]
    public function apiGetCategories(Request $request) : Response
    {
        $qb = $this->entityManager->getRepository(Category::class)->createQueryBuilder('c');
        $countFiltered = count($qb->getQuery()->getResult());

        if (!empty($request->get('searchValue'))) {
            $qb->where('c.name LIKE :search')->setParameter('search', '%'.$request->get('searchValue').'%');
        }
        $apiGetCategoriesResponse = new ApiGetCategoriesResponse();

        $paginator = new \App\Utils\Paginator($qb);
        $apiGetCategoriesResponse->data = [];
        $apiGetCategoriesResponse->recordsTotal =  $this->entityManager->getRepository(Category::class)->count([]);
        $apiGetCategoriesResponse->recordsFiltered = $countFiltered;

        $page = ($request->get('start') / $request->get('length')) + 1;
        /** @var Category $category */
        foreach ($paginator->pagination($page)->getResult() as $category) {
            unset($apiCategoryCommon);

            $apiCategoryCommon = new ApiCategoryCommon();
            $apiCategoryCommon->id = $category->getId();
            $apiCategoryCommon->name = $category->getName();
            $apiCategoryCommon->isPublished = $category->getIsPublished();
            $apiCategoryCommon->alias = $category->getAlias();


            $apiGetCategoriesResponse->data[] = $apiCategoryCommon;
        }
        return $this->json($apiGetCategoriesResponse);
    }


    /**
     * Страница: Добавление категории
     */
    #[Route('/add', name: 'add')]
    public function addCategory() : Response
    {
        return $this->render('admin/shop/categories/addCategory.html.twig', $this->getTemplateVars());
    }

    /**
     * Действие: Поменять статус категории
     */
    #[Route('/change-status', name: 'change_status')]
    public function changeStatus(Request $request): Response
    {
        return $this->process(
            $request,
            ShopService::class,
            'changeStatusIsActive',
            ShopCategoryChangeStatusForm::class,
        );
    }

    /**
     * Сохранить Категорию
     */
    #[Route('/save', name: 'save')]
    public function saveCategory(Request $request): Response
    {
        return $this->process(
            $request,
            ShopService::class,
            'saveCategory',
            ShopSaveCategoryForm::class,
        );
    }


    /**
     * Страница: Редактирование категории
     */
    #[Route('/edit/{categoryId}', name: 'edit')]
    public function editCategory(int $categoryId): Response
    {
        $category = $this->managerRegistry->getRepository(Category::class)->findOneBy(
            [
                'id' => $categoryId,
            ]
        );

        $this->addTemplateVars(
            [
                'category' => $category,
            ]
        );

        return $this->render('admin/shop/categories/edit.html.twig', $this->getTemplateVars());
    }


    /**
     * Удаление категории
     */
    #[Route('/remove/{categoryId}', name: 'remove')]
    public function removeCategory(Request $request): Response
    {
        // todo: нужно проверить
        return $this->process(
            $request,
            ShopService::class,
            'removeCategory',
            ShopRemoveCategoryForm::class,
        );
    }
}
