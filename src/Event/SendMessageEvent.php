<?php
declare(strict_types=1);

namespace App\Event;

use App\Dto\Requests\Site\FeedbackFormRequest;
use Symfony\Contracts\EventDispatcher\Event;

/**
 * Событие: Отправка письма через форму запроса
 */
class SendMessageEvent extends Event
{
    final public const NAME = 'app.send_message';

    public function __construct(public FeedbackFormRequest $message)
    {
    }

    /**
     * Содержимое сообщения: Форма обратной связи
     */
    public function getMessage(): FeedbackFormRequest
    {
        return $this->message;
    }
}
