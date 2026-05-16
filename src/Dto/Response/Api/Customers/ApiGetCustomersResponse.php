<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Customers;


class ApiGetCustomersResponse {

    public int $recordsFiltered;
    public int $recordsTotal;
    /** @var ApiCustomerCommon[] Список покупателей*/
    public array $data;

}
