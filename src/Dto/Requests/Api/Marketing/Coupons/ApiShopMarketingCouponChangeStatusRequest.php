<?php
declare(strict_types=1);

namespace  App\Dto\Requests\Api\Marketing\Coupons;


/**
 * Ответ на запрос изменения статуса активности купона
 */
class ApiShopMarketingCouponChangeStatusRequest {
    public int $couponId;

    /** @var bool Новый статус */
    public bool $newStatus;

    /** @var bool Старый статус */
    public bool $oldStatus;
}