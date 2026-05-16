<?php
declare(strict_types=1);

namespace App\Controller\Admin\Shop;

use App\Controller\Admin\AdminBaseController;
use App\Dto\Response\Api\Orders\ApiGetOrdersResponse;
use App\Dto\Response\Api\Orders\ApiOrderCommon;
use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Order;
use App\Form\Admin\ShopOrderChangeStatusForm;
use App\Form\Admin\ShopOrderRemoveForm;
use App\Service\Admin\OrderService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use JetBrains\PhpStorm\Pure;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер Заказов
 */
#[Route('/admin/shop/orders', name: 'admin_shop_orders_')]
class AdminShopOrdersController extends AdminBaseController
{
    private ObjectManager $entityManager;

    public function __construct(
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
    ) {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);

        $this->entityManager = $this->managerRegistry->getManager();
        $this->addTemplateVars(
            [
                'controller_name' => 'AdminShopOrdersController',
            ]
        );
    }

    /**
     * Страница: Список заказов
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $orders = $this->managerRegistry->getRepository(Order::class)->findBy(
            [],
            ['createdAt' => 'DESC'],
        );

        $this->addTemplateVars(
            [
                'orders' => $orders,
            ]
        );

        return $this->render('admin/shop/orders/ordersList.html.twig', $this->getTemplateVars());
    }

    /**
     * Страница: Список заказов
     */
    #[Route('/api/orders', name: 'ajax')]
    public function apiOrders(Request $request): Response
    {
        $qb = $this->entityManager->getRepository(Order::class)->createQueryBuilder('o');

        $status = array_search($request->get('status'), Order::STATUSES) ?? 'new';

        if (!empty($status)) {
            $qb->andWhere('o.status = :status')->setParameter('status', $status);
        }

        if (!empty($request->get('searchValue'))) {
            $searchValue   = $request->get('searchValue');
            $searchPattern = '%'.$searchValue.'%';

            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('o.id', ':search'),
                    $qb->expr()->like('o.phone', ':search'),
                    $qb->expr()->like('o.fio', ':search')
                )
            )->setParameter('search', $searchPattern);
        }


        $qb->orderBy('o.createdAt', 'DESC');

        $countFiltered = count($qb->getQuery()->getResult());
        $paginator = new \App\Utils\Paginator($qb);

        $apiGetOrdersResponse = new ApiGetOrdersResponse();
        $apiGetOrdersResponse->data = [];
        $apiGetOrdersResponse->recordsTotal    = $this->entityManager->getRepository(Order::class)->count([]);
        $apiGetOrdersResponse->recordsFiltered = $countFiltered;
        
        $page = ($request->get('start') / $request->get('length')) + 1;
        /** @var Order $order */
        foreach ($paginator->pagination($page)->getResult() as $order) {
            unset($apiOrderCommon);

            $apiOrderCommon = new ApiOrderCommon();
            $apiOrderCommon->id = $order->getId();
            $apiOrderCommon->orderId = $order->getIdWithPrefix();
            $apiOrderCommon->createdAt = $order->getCreatedAt()->format('Y-m-d H:i');
            $apiOrderCommon->fio = $order->getFio();
            $apiOrderCommon->phone = $order->getPhone();
            $apiOrderCommon->totalPrice = $order->getTotalPrice();
            $apiOrderCommon->deliveryType = $order->getDeliveryType();
            $apiOrderCommon->paymentType = $order->getPaymentType();
            $apiOrderCommon->status = $order->getStatus();
            $apiOrderCommon->statusText = $order->getStatusRu();

            if ($order->getRemovedAt()) {
                $apiOrderCommon->removedAt = $order->getRemovedAt()->format('Y-m-d H:i');
            }

            $apiGetOrdersResponse->data[] = $apiOrderCommon;
        }

        return $this->json($apiGetOrdersResponse);
    }

    /**
     * Страница: Добавление заказа
     */
    #[Route('/add', name: 'add')]
    public function addOrder(): Response
    {
        // todo: добавление заказа через админку
        return $this->render('admin/shop/orders/addOrder.html.twig', $this->getTemplateVars());
    }

    /**
     * Список заказов по статусу
     *
     *
     */
    #[Route('/{ordersType}', name: 'by_type')]
    public function ordersListByStatus(string $ordersType): Response
    {
        $this->addTemplateVars(
            [
                'ordersType' => $ordersType,
            ]
        );

        return $this->render('admin/shop/orders/ordersList.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Просмотр заказа
     *
     *
     */
    #[Route('/show/{orderId}', name: 'show')]
    public function showOrder(int $orderId): Response
    {
        $order = $this->managerRegistry->getRepository(Order::class)->findBy(
            [
                'id' => $orderId,
            ],
        );

        $this->addTemplateVars(
            [
                'order' => $order,
            ]
        );

        return $this->render('admin/shop/orders/showOrder.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Редактирование заказа
     *
     *
     */
    #[Route('/edit/{orderId}', name: 'edit')]
    public function editOrder(int $orderId): Response
    {
        /** @var Order $order */
        $order = $this->managerRegistry->getRepository(Order::class)->findOneBy(
            [
                'id' => $orderId,
            ],
        );

        $this->addTemplateVars(
            [
                'order'              => $order,
                'available_statuses' => Order::STATUSES,
            ]
        );

        return $this->render('admin/shop/orders/editOrder.html.twig', $this->getTemplateVars());
    }


    /**
     * Действие: Удалить заказ
     *
     *
     */
    #[Route('/remove/{orderId}', name: 'remove')]
    public function removeOrder(int $orderId, Request $request): Response
    {
        return $this->process(
            $request,
            OrderService::class,
            'removeOrder',
            ShopOrderRemoveForm::class,
        );
    }


    /**
     * Поменять статус заказа
     *
     *
     */
    #[Route('/changeStatus/{orderId}', name:'change_status')]
    public function changeOrderStatus(int $orderId, Request $request): Response
    {
        return $this->process(
            $request,
            OrderService::class,
            'changeOrderStatus',
            ShopOrderChangeStatusForm::class,
        );
    }
}
