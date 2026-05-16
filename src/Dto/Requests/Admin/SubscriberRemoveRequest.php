<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

/**
 * Объект запроса на удаление тега
 */
class SubscriberRemoveRequest {

    /** @var int|null Id тега */
    public ?int $subscriberId = null;

}
