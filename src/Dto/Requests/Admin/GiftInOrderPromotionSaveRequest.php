<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;


class GiftInOrderPromotionSaveRequest {

    /** @var int|null Идентификатор акции */
    public ?int $id = null;

    /** @var string Название промо акции */
    public string $name;

    /** @var bool Флаг: Активен */
    public bool $isActive;

    /** @var int|null Условие: сумма заказа ОТ */
    public ?int $orderAmountFrom = null;

    /** @var int|null Условие: сумма заказа ДО */
    public ?int $orderAmountTo = null;

    /** @var array Подарки доступные для выбора при заказе */
    public array $giftsIds = [];
}
