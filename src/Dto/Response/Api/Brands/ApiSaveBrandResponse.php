<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Brands;


/**
 * Класс ответа на запрос saveBrand
 */
class ApiSaveBrandResponse {
    /** @var bool Операция прошла успешно */
    public bool $isOk;

    /** @var int|null - ID сохраненного бренда */
    public ?int $brandId = null;
    public string $message;
    public ?string $error = null;
}
