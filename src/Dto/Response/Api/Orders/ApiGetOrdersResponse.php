<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Orders;


class ApiGetOrdersResponse {
    public int $recordsFiltered;
    public int $recordsTotal;
    public array $data;
}
