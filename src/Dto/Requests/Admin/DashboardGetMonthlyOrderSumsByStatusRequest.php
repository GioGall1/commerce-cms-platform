<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;


/**
 * Dashboard Request
 *
 * Запрос на получение данных о сумме заказов с определенным статусом за год разбитый по месяцам
 */
class DashboardGetMonthlyOrderSumsByStatusRequest {

    /** @var int Даннные за какой год требуются */
    public int $year;

    /** @var array Статусы заказов, если не передавать, то заказы вернуться по всем статусам */
    public array $orderStatus = [];


}