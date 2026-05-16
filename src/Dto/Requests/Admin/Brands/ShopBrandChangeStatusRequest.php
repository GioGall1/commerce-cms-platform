<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin\Brands;

class ShopBrandChangeStatusRequest {

    /** @var bool Новый статуса */
    public bool $newStatus;


    /** @var bool Старый статуса */
    public bool $oldStatus;

    public int $brandId;

}
