<?php
declare(strict_types=1);

namespace App\Dto\Response;

use App\Entity\Product;

/**
 * Список найденных товаров
 */
class SearchProductsByTitleOrSkuResponse {

    /** @var Product[]  */
    public array $productsList;
}
