<?php
declare(strict_types=1);

namespace App\Dto\Response\External1c;

/**
 * Ответ от 1с по запросу товаров
 */
class GetProductsResponse {
    /** @var CommonGetProductItemResponse[] Товары */
    public array $products = [];

    /** @var int Всего товаров */
    public int $totalProducts;
}