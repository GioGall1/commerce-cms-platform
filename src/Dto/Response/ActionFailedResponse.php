<?php
declare(strict_types=1);

namespace App\Dto\Response;

/**
 * Ответ в случае невыполнения действия
 */
class ActionFailedResponse {

    /** @var string Сообщение для пользователя */
    public string $message;

    /** @var string Информация об ошибке */
    public string $error;

    /** @var bool Флаг статуса запроса */
    public bool   $status = false;

    /** @var string Тип ответа */
    public string $type = 'error';

    /** @var bool Действие выполнено */
    public bool $isOk = false;

    public bool $addedNewEntity = false;

    /** @var string|bool Запрос в сыром виде */
    public string|bool $raw;

    /** @var int Код ошибки  */
    public int $responseStatusCode = 400;

    public function __construct(string $message = '', string $error = '')
    {
        $this->message = $message;
        $this->error = $error;
    }
}
