<?php
declare(strict_types=1);

namespace App\Event;

use App\Entity\Order;
use Symfony\Contracts\EventDispatcher\Event;

/**
 * Событие: Создание нового заказа
 */
class OrderCreatedEvent extends Event
{
    final public const NAME = 'app.order_created';

    public function __construct(private readonly Order $order)
    {
    }

    /**
     * Вернуть ID заказа
     */
    public function getOrder(): Order
    {
        return $this->order;
    }
}
