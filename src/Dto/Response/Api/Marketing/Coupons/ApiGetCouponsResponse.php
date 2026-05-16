<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Marketing\Coupons;


class ApiGetCouponsResponse {
    public int $recordsFiltered;
    public int $recordsTotal;
    public array $data;
}
