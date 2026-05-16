<?php
declare(strict_types=1);

namespace App\Dto\Requests\Site;

/**
 * Отправка сообщения
 */
class SendMessageDto {
    public string $email;
}