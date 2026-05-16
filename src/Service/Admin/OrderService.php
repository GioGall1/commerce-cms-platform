<?php
declare(strict_types=1);

namespace App\Service\Admin;


use App\Dto\Requests\Admin\ShopOrderChangeStatusRequest;
use App\Dto\Requests\Admin\ShopOrderRemoveRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Order;
use DateTimeImmutable;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;

/**
 * Сервис Заказов
 */
class OrderService
{

    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry,
    )
    {
        $this->entityManager   = $this->managerRegistry->getManager();
    }

    /**
     * Изменить статус заказа
     *
     *
     */
    public function changeOrderStatus(ShopOrderChangeStatusRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        /** @var Order $order */
        $order = $this->entityManager->getRepository(Order::class)->find($request->orderId);

        if (array_key_exists($request->newStatus, Order::STATUSES)) {
            $order->setStatus($request->newStatus);

            $this->entityManager->persist($order);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->status = true;
            $response->message = 'Статус заказа успешно изменен.';
        } else {
            $response = new ActionFailedResponse();
            $response->error = 'Некорректный статус заказа.';
        }

        return $response;
    }

    /**
     * Удалить заказ
     *
     * @param ShopOrderRemoveRequest $request
     *
     * @return ActionFailedResponse|ActionSuccessResponse
     */
    public function removeOrder(ShopOrderRemoveRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        /** @var Order $order */
        $order = $this->entityManager->getRepository(Order::class)->findOneBy([
            'id' => $request->orderId
        ]);

        // Меняем статус на Удален
        $shopOrderChangeStatusRequest = new ShopOrderChangeStatusRequest;
        $shopOrderChangeStatusRequest->orderId = $request->orderId;
        $shopOrderChangeStatusRequest->newStatus = Order::STATUS_REMOVED;

        // todo: рефакторинг
        $changeStatusResponse = $this->changeOrderStatus($shopOrderChangeStatusRequest);

        if($changeStatusResponse->status) {
            $order->setRemovedAt(new DateTimeImmutable('now'));

            $this->entityManager->persist($order);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->status = true;
            $response->message = 'Заказ удален.';
        } else {
            $response = new ActionFailedResponse();
            $response->status = false;
            $response->message = 'Некорректный статус заказа';
            $response->error = 'Некорректный статус заказа';
        }

        return $response;
    }
}
