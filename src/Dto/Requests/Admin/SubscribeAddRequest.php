<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

/**
 * Добавление новой подписки через админку
 */
class SubscribeAddRequest {

    public string $email;

    public bool $isActive = false;
    public bool $isEmailConfirmated = false;

    public ?int $subscriberId = null;
}