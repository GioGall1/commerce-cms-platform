<?php
declare(strict_types=1);

namespace App\Dto\Response;

/**
 * Ответ в случае успешного выполнения действия
 */
class ActionSuccessResponse {
    /** @var string Сообщение для пользователя */
    public string $message;

    /** @var bool Флаг статуса запроса */
    public bool $status = true;

    /** @var string Тип ответа */
    public string $responseType = 'success';

    /** @var string Тип ответа */
    public string $type = 'success';

    /** @var bool Флаг: Действие успешно выполнено */
    public bool $isOk = true;

    public bool $addedNewEntity = false;

    /** @var int Код ответа */
    public int $responseStatusCode = 200;


    public function __construct(string $message = '')
    {
        $this->message = $message;
    }
}
