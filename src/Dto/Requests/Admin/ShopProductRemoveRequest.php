<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

/**
 * Объект запроса на удаление товара
 */
class ShopProductRemoveRequest {

    /** @var int|null Id товара */
    public ?int $productId = null;

}
