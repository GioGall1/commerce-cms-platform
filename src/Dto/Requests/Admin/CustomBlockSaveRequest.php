<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;


/**
 * Класс запроса для добавление CustomBlock
 */
class CustomBlockSaveRequest {

    /** @var int|null id CustomBlock */
    public ?int $customBlockId = null;

    /** @var string|null Описание блока */
    public ?string $customBlockDescription = null;

    /** @var string Путь страницы */
    public string $url;

    /** @var string|null Заголовок */
    public ?string $title = null;

    /** @var int Вес */
    public int $weight;

    /** @var string|null Содержимое блока */
    public ?string $body = null;
}
