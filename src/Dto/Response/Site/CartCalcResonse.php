<?php
declare(strict_types=1);

namespace App\Dto\Response\Site;

/**
 * Response для пересчета корзины
 */
class CartCalcResonse {

    /** @var int Сумма товаров в корзине */
    public int $totalCartItemsPrice = 0;

    /** @var int Итого размер скидки */
    public int $totalDiscount = 0;

    /** @var string Знак скидки %|Р */
    public string $discountSign;

    /** @var int Сумма товаров с учетом всех скидок */
    public int $totalCartItemsPriceAfterAllDiscount = 0;
}
