<?php
declare(strict_types=1);

namespace App\Dto\Response\External1c;

/**
 * Ответ от 1с по запросу товаров
 */
class CommonGetProductItemResponse {
    /** @var int Кол-во товара на складах */
    public int $amount;

    /** @var int Стоимость товара */
    public int $price;

    /** @var string Гарантировано уникальный и неизменяемый ID товара в 1с */
    public string $productGUID;

    /** @var string Код товара в 1с */
    public string $productCode;

    /** @var string Название товара в 1с */
    public string $productName;

    /** @var string Артикул товара в 1с */
    public string $productSku;
}