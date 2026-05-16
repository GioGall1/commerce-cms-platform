<?php
declare(strict_types=1);

namespace App\Message\external1c;

/**
 * Класс сообщения для консьюмера который добавляет новый заказ в 1с
 *
 * @package App\Message
 */
class NewOrderMessage
{
    /**
     *  Название события, должно совпадать с названием метода API по спецификации
     */
    final public const API_EVENT = 'createContent';

    public function __construct(
        /**
         * @var int ID заказа
         */
        private readonly int $orderId
    )
    {
    }

    public function getApiEvent(): string
    {
        return self::API_EVENT;
    }

    /**
     * Вернуть ID заказа
     */
    public function getOrderId(): int
    {
        return $this->orderId;
    }
}