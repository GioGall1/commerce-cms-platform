<?php
namespace App\Dto\Response\Site;

class ProductsResponse {
    public int $currentPage;
    public int $totalPages;
    public int $totalProducts;
    public int $numProductsPerPage;

    public string $html;
}
