<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Marketing\Coupons;


class ApiCouponCommon {

    public int $id;
    public string $code;
    public string $discountAmount;
    public string $timeOfAction;
    public bool $isActive;

}