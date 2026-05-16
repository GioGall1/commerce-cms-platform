<?php
declare(strict_types=1);

namespace App\Dto\Requests;

/**
 * Запрос поиска товара по артикулу или названию
 */
class SearchProductsByTitleOrSkuRequest {

    /** @var string Поисковой запрос */
    public string $search;

    /** @var int Кол-во товаров для возврата */
    public int $limit = 8;
}
