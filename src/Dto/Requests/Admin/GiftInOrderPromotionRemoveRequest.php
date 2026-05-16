<?php

declare(strict_types=1);

namespace App\Dto\Requests\Admin;

/**
 * Запрос на удаление акции "Подарок при заказе"
 */
class GiftInOrderPromotionRemoveRequest {

    /** @var int ID акции */
    public int $id;

}
