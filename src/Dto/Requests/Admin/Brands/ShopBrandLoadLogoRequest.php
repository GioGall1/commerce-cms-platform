<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin\Brands;

class ShopBrandLoadLogoRequest {

    public $logo;
    public ?int $brandId = null;

}
