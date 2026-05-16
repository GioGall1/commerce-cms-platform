<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api;

use Doctrine\ORM\Tools\Pagination\Paginator;

class ApiGetBrandsResponse {
    public int $recordsFiltered;
    public int $recordsTotal;
    public array $data;
}
