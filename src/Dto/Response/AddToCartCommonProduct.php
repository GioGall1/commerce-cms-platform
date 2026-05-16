<?php
declare(strict_types=1);

namespace App\Dto\Response;

class AddToCartCommonProduct {
    public ?string $message = null;
    public int   $status;
    /** @var string Название товара */
    public string $name;
    /** @var int Текущая цена */
    public int $price;
    /** @var int Старая цена на товар */
    public int $oldPrice;
    /** @var string Фото товара  */
    public string $photo;

}
