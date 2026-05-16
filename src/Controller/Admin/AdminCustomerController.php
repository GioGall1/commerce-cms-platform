<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Dto\Response\Api\Customers\ApiCustomerCommon;
use App\Dto\Response\Api\Customers\ApiGetCustomersResponse;
use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Page;
use App\Entity\User;
use App\Form\Admin\ContentSavePageForm;
use App\Service\Admin\PageService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер статических страниц
 */
#[Route('/admin/customers', name: 'admin_customers_')]
class AdminCustomerController extends AdminBaseController
{
    private ObjectManager $entityManager;

    public function __construct
    (
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
    ) {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);

        $this->entityManager   = $this->managerRegistry->getManager();
        $this->addTemplateVars(
            [
                'controller_name' => 'AdminCustomerController',
            ]
        );
    }

    /**
     * Страница: Список покупателей
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        // todo: нужно выводить клиентов, а не страницы
        $users = $this->managerRegistry->getRepository(User::class)->findAll();

        $this->addTemplateVars(
            [
                'users' => $users,
            ]
        );

        return $this->render('admin/customers/list.html.twig', $this->getTemplateVars());
    }


    /**
     * Список покупателей
     */
    #[Route('/api/customers', name: 'ajax')]
    public function apiGetBrands(Request $request): Response
    {
        $qb = $this->entityManager->getRepository(User::class)->createQueryBuilder('u');
        $countFiltered = count($qb->getQuery()->getResult());

        if (!empty($request->get('searchValue'))) {
            $qb->where('u.email LIKE :search')->setParameter('search', '%'.$request->get('searchValue').'%');
        }
        $apiGetCustomersResponse = new ApiGetCustomersResponse();

        $paginator = new \App\Utils\Paginator($qb);
        $apiGetCustomersResponse->data = [];
        $apiGetCustomersResponse->recordsTotal =  $this->entityManager->getRepository(Brand::class)->count([]);
        $apiGetCustomersResponse->recordsFiltered = $countFiltered;

        $page = ($request->get('start') / $request->get('length')) + 1;
        /** @var User $user */
        foreach ($paginator->pagination($page)->getResult() as $user) {
            unset($apiCustomerCommon);

            $apiCustomerCommon = new ApiCustomerCommon();
            $apiCustomerCommon->id = $user->getId();
            $apiCustomerCommon->fio = $user->getFio();
            $apiCustomerCommon->email = $user->getEmail();
            $apiCustomerCommon->isEmailConfirmed = $user->isEmailConfirmed();
            $apiCustomerCommon->isAgreeNewsletter = $user->isAgreeNewsletter();
            $apiCustomerCommon->createdAt = $user->getCreatedAt()->format('Y-m-d H:i:s');
            $apiCustomerCommon->updatedAt = $user->getUpdatedAt()->format('Y-m-d H:i:s');

            $apiGetCustomersResponse->data[] = $apiCustomerCommon;
        }
        return $this->json($apiGetCustomersResponse);
    }

    /**
     * Страница: Добавление покупателя
     */
    #[Route('/add', name: 'add')]
    public function addCustomer(Request $request): Response
    {
        // todo: добавление покупателя!!! а не страницы!!
        if ($request->isMethod('POST')) {
            $result =  $this->process(
                $request,
                PageService::class,
                'addCustomers',
                ContentSavePageForm::class,
            );

            if ($result) {
                $this->addFlash(
                    'success',
                    'Страница добавлена!'
                );
            } else {
                $this->addFlash(
                    'danger',
                    'Ошибка! Не удалось сохранить страницу!'
                );
            }

            return $this->redirectToRoute('admin_customers_index');
        }

        $brands     = $this->managerRegistry->getRepository(Brand::class)->findAll();
        $categories = $this->managerRegistry->getRepository(Category::class)->findAll();

        return $this->render('admin/page/add.html.twig', [
            'controller_name' => 'AdminBaseController',
            'brands'          => $brands,
            'categories'      => $categories,
        ]);
    }


    /**
     * Действие: Удалить покупателя
     */
    #[Route('/remove/{customerId}', name: 'remove')]
    public function removeCustomer(int $pageId): Response
    {
        // todo: удалить страницу
        return $this->render('admin/customers/edit.html.twig', [
            'controller_name' => 'AdminCustomerController',
        ]);
    }


    /**
     * Страница: Редактирование покупателя
     *
     *
     */
    #[Route('/edit/{customerId}', name: 'edit')]
    public function editPage(int $pageId, Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $result =  $this->process(
                $request,
                PageService::class,
                'editCustomers',
                ContentSavePageForm::class,
            );

            if ($result) {
                $this->addFlash(
                    'success',
                    'Ваши изменения сохранены!'
                );
            } else {
                $this->addFlash(
                    'danger',
                    'Ошибка! Не удалось сохранить страницу!'
                );
            }

            return $this->redirectToRoute('admin_page_index');
        }

        $page = $this->managerRegistry->getRepository(Page::class)->findOneBy(
            [
                'id' => $pageId,
            ]
        );

        $brands     = $this->managerRegistry->getRepository(Brand::class)->findAll();
        $categories = $this->managerRegistry->getRepository(Category::class)->findAll();

        return $this->render('admin/customers/edit.html.twig', [
            'controller_name' => 'AdminCustomerController',
            'page'            => $page,
            'brands'          => $brands,
            'categories'      => $categories,
        ]);
    }


}
