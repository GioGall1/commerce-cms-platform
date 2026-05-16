<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

/**
 * Запрос на смену статуса активности(Product::isActive) товара
 */
final class ShopProductChangeStatusRequest {

    /**
     * Название статуса: isActive
     * @todo: ???
     */
    private const STATUS_NAME = 'isActive';

    /** @var bool Новый статус */
    public bool $newStatus;

    /** @var bool Старый статус */
    public bool $oldStatus;

    /** @var int ID заказа */
    public int $productId;

}
