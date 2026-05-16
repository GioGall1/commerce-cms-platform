<?php
declare(strict_types=1);

namespace App\Dto\Requests\Site;

/**
 * Отправка сообщения через форму обратной связи
 */
class FeedbackFormRequest {
    public string $email;
    public string $name;
    public string $message;
}