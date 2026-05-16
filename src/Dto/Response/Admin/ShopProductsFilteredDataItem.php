<?php
declare(strict_types=1);

namespace App\Dto\Response\Admin;

/**
 * for DataTable
 */
class ShopProductsFilteredDataItem {


    public int $id;
    public ?string $sku = null;
    public string $photo;
    public string $name;
    public int $stock;
    public int $price;
    public string $category;
    public bool $isActive;
    public string $action;
    public string $test;
    public string $brandName;
    public array $tags = [];
    /** @var array Бренд */
    public array $brand = [];
    public string $alias;

}