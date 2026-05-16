<?php
declare(strict_types=1);

namespace App\Dto\Response;

use JetBrains\PhpStorm\Pure;

class RemoveProductFromCartResponse {
    public ?string $message = null;
    public int   $status;
    public AddToCartCommonProduct $product;

    /** @var int|null Кол-во товаров в корзине */
    public ?int $totalProductsInCar = null;

    /** @var int|null Сумма заказов в корзине */
    public ?int $cartTotalPrice = null;

    /** @var bool Флаг: Товар успешно удален */
    public bool $productRemoved;

    // todo: это тут зачем?
    #[Pure] public function __construct() {
        $this->product = new AddToCartCommonProduct();
    }

}
