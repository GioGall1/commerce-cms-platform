<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

use DateTimeImmutable;

/**
 * Класс запроса для добавление купона
 */
class ContentCouponSaveCouponRequest {

    /** @var int|null ID купона */
    public ?int $couponId = null;

    /** @var string Код купона */
    public string $code;

    /** @var int Размер скидки */
    public int $discount_amount;

    /** @var int Тип скидки */
    public int $discount_type;

    /** @var bool Статус купона (Флаг опубликовано или нет) */
    public bool $isPublished;

    /** @var DateTimeImmutable|null Дата начала купона */
    public ?DateTimeImmutable $start_datetime = null;

    /** @var DateTimeImmutable|null Дата окончания купона */
    public ?DateTimeImmutable $end_datetime = null;
}
