<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

/**
 * Запрос на смену статуса
 */
class ShopOrderChangeStatusRequest {
    /** @var int ID нового статуса */
    public int $newStatus;

    /** @var int ID заказа */
    public int $orderId;

}
