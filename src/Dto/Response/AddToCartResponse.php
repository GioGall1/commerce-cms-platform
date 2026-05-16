<?php
declare(strict_types=1);

namespace App\Dto\Response;

use JetBrains\PhpStorm\Pure;

class AddToCartResponse {
    public ?string $message = null;
    public int   $status;

    /** Флаг: Действие выполнено*/
    public bool $isOk;

    public AddToCartCommonProduct $product;
    /** @var int|null Сумма товаров в заказе */
    public ?int $cartTotalPrice = null;
    /** @var int Кол-во товара в корзине */
    public int $quantity;


    #[Pure] public function __construct() {
        $this->product = new AddToCartCommonProduct();
    }

}
