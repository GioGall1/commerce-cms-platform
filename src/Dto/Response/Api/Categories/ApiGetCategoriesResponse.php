<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Categories;


class ApiGetCategoriesResponse {
    public int $recordsFiltered;
    public int $recordsTotal;
    public array $data;
}
