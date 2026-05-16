<?php
declare(strict_types=1);

namespace App\Dto\Response\Site\Common;

/**
 * Класс описывающий товар в заказе
 */
class SiteCreateOrderProductCommon
{

    /** @var int ID товара */
    public int $id;

    /** @var string Название товара */
    public string $name;

    /** @var int Стоимость товара */
    public int $price;

    /** @var string Название бренда */
    public string $brand;

    /** @var string Категория товара */
    public string $category;

    /** @var int Кол-во товара в заказе */
    public int $quantity;
}
