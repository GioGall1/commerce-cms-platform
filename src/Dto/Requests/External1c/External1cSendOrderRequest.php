<?php
declare(strict_types=1);

namespace App\Dto\Requests\External1c;

use App\Entity\Coupon;
use DateTimeImmutable;

class External1cSendOrderRequest {
    /** @var int|null ID заказа на сайте */
    public ?int $id = null;

    /** @var DateTimeImmutable Дата создания заказа*/
    public DateTimeImmutable $createdAt;

    /** @var DateTimeImmutable Дата обновления заказа */
    public DateTimeImmutable $updatedAt;

    /** @var string ФИО клиента */
    public string $fio;

    /** @var string|null Комментарий к заказу */
    public ?string $comment = null;

    /** @var string Адрес доставки */
    public string $adress;

    /** @var string Email клиента */
    public string $email;

    /** @var string Телефон клиента */
    public string $phone;

    /** @var string Способ доставки */
    public string $deliveryType;

    /** @var string Способ оплаты */
    public string $paymentType;

    /** @var string|null Код доставки */
    public ?string $chosenPost = null;

    /** @var int Стоимость */
    public int $shippingCost;

    /** @var int Статус */
    public int $status;

    /** @var Coupon|null Купон */
    public ?Coupon $coupon = null;

    /** @var int|null Тип скидки */
    public ?int $discountType = null;

    /** @var int|null Размер скидки */
    public ?int $discountAmount = null;

    /** @var int ИТОГО стоимость товаров */
    public int $totalPrice;

    /** @var array Товары */
    public array $items;

    /** @var array Подарки к заказу */
    public array $gifts;


}