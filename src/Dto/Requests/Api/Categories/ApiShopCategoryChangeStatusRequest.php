<?php
declare(strict_types=1);

namespace  App\Dto\Requests\Api\Categories;


/**
 * Ответ на запрос изменения статуса активности категории
 */
class ApiShopCategoryChangeStatusRequest {
    public int $categoryId;

    /** @var bool Новый статус */
    public bool $newStatus;

    /** @var bool Старый статус */
    public bool $oldStatus;
}