<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Orders;


class ApiOrderCommon {

    public int $id;
    public string $orderId;
    public int $totalPrice;
    public int $countOrder;
    public string $createdAt;
    public string $fio;
    public string $email;
    public string $phone;
    public string $price;
    public string $adress;
    public string $deliveryType;
    public string $paymentType;
    public string $comment;
    public int $status;
    public string $statusText;
    public string $test;
    public ?string $removedAt;
    public ?string $action = '';


}
