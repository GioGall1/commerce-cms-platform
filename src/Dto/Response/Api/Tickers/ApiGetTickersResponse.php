<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Tickers;


class ApiGetTickersResponse {
    public int $recordsFiltered;
    public int $recordsTotal;
    public array $data;
}
