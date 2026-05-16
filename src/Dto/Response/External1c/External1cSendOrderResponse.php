<?php
declare(strict_types=1);

namespace App\Dto\Response\External1c;

/**
 * Ответ от 1с после отправки заказа
 */
class External1cSendOrderResponse {

    /** @var string UUID Заказа */
    public string $UUID;

    /** @var string Номер заказа (может меняться) */
    public string $number;
}