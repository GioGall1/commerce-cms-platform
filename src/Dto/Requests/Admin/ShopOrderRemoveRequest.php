<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

/**
 * Объект запроса на удаление заказа
 */
class ShopOrderRemoveRequest {

    /** @var int Id заказа */
    public int $orderId;

}
