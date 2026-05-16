<?php
declare(strict_types=1);

namespace App\Dto\Response\Admin;

/**
 * for DataTable
 */
class ShopProductsFilteredResponse {
    public int $recordsTotal = 0;
    public int $recordsFiltered = 0;

    /** @var array Product[] */
    public array $data = [];
}