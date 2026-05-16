<?php
declare(strict_types=1);

namespace  App\Dto\Requests\Api\Tickers;


/**
 * Ответ на запрос изменения статуса активности купона
 */
class ApiTickerChangeStatusRequest {
    public int $tickerId;

    /** @var bool Новый статус */
    public bool $newStatus;

    /** @var bool Старый статус */
    public bool $oldStatus;
}