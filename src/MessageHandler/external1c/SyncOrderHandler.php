<?php
declare(strict_types=1);

namespace App\MessageHandler\external1c;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use App\Dto\Requests\External1c\External1cSendOrderRequest;
use App\Entity\Order;
use App\Message\external1c\NewOrderMessage;
use App\MessageHandler\MessageHandlerException;
use App\Service\External1cService;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Throwable;

/**
 * Консьюмер: Синхронизация заказов с 1с
 */
#[AsMessageHandler]
class SyncOrderHandler
{
    private readonly ObjectManager $entityManager;
    public function __construct(
        private readonly EventDispatcherInterface $eventDispatcher,
        private readonly ManagerRegistry $managerRegistry,
        private readonly External1cService $external1cService,
    ) {
        $this->entityManager   = $managerRegistry->getManager();
    }
    /**
     * @throws MessageHandlerException
     */
    public function __invoke(NewOrderMessage $message)
    {
        try {
            /** @var Order $order */
            $order = $this->entityManager->getRepository(Order::class)->findOneBy([
                'id' => $message->getOrderId(),
            ]);

            $request = new External1cSendOrderRequest();
            $request->id = $order->getId();
            $request->createdAt = $order->getCreatedAt();
            $request->updatedAt = $order->getUpdatedAt();
            $request->fio = $order->getFio();
            $request->comment = $order->getComment();
            $request->adress = $order->getAdress();
            $request->email = $order->getEmail();
            $request->phone = $order->getPhone();
            $request->deliveryType = $order->getDeliveryType();
            $request->paymentType = $order->getPaymentType();
            $request->chosenPost = $order->getChosenPost();
            $request->shippingCost = $order->getShippingCost();
            $request->status = $order->getStatus();
            $request->coupon = $order->getCoupon();
            $request->discountType = $order->getDiscountType();
            $request->discountAmount = $order->getDiscountAmount();
            $request->totalPrice = $order->getTotalPrice();

            $request->items = [];
            foreach ($order->getOrderItems() as $orderItem) {
                $item['_id'] = $orderItem->getId();
                $item['_external_1c_id'] = $orderItem->getProduct()->getExternal1cId();
                $item['sku'] = $orderItem->getProduct()->getSku();
                $item['name'] = $orderItem->getName();
                $item['price'] = $orderItem->getDiscountedPrice() ?? $orderItem->getPrice();
                $item['old_price'] = $orderItem->getPrice();
                $item['quantity'] = $orderItem->getQuantity();

                $request->items[] = $item;
            }

            $request->gifts = [];
            foreach ($order->getGifts() as $orderGift)
            {
                $gift['_id'] = $orderGift->getId();
                $gift['_external_1c_id'] = '';
                $gift['name'] = $orderGift->getName();
                $gift['sku'] = $orderGift->getProduct()->getSku();
                $gift['quantity'] = $orderGift->getQuantity();
                $gift['createdAt'] = $orderGift->getCreatedAt();
                $gift['updatedAt'] = $orderGift->getUpdatedAt();

                $request->gifts[] = $gift;
            }
            var_dump($request);
            exit();

            $response = $this->external1cService->sendOrder($request);

            $order->setExternal1cId($response->UUID);

            $this->entityManager->persist($order);
            $this->entityManager->flush();


         } catch (Throwable $e) {
            // $errorEvent = new ErrorEvent($exception);
            // $this->eventDispatcher->dispatch($errorEvent, ErrorEvent::NAME);

            throw new MessageHandlerException($e->getMessage(), 0, $e);
        }
    }
}
