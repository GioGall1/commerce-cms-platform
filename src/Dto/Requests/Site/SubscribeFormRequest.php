<?php
declare(strict_types=1);

namespace App\Dto\Requests\Site;

/**
 * Форма подписки: запрос на подписку
 */
class SubscribeFormRequest {
    public string $email;
}