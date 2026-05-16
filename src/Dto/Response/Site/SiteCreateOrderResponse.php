<?php

declare(strict_types=1);

namespace App\Dto\Response\Site;

use App\Dto\Response\Site\Common\SiteCreateOrderProductCommon;

/**
 * Класс ответа при создании заказа
 */
class SiteCreateOrderResponse {

    /** @var bool Флаг все ли ок  */
    public bool $isOk;

    /** @var int ID заказа */
    public int $orderId;

    /** @var int Стоимость доставки */
    public int $shippingCost;

    /** @var float Сумма заказа с учетом доставки */
    public float $revenue;

    /** @var SiteCreateOrderProductCommon[] Массив товаров в заказе */
    public array $products;


}
