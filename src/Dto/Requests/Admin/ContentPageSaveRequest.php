<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

class ContentPageSaveRequest {

    /** @var string Заголовок */
    public string $title;

    /** @var bool Статус: Опубликован */
    public bool|int $isPublished = false;

    /** @var string|null Контент страницы (тело) */
    public ?string $body = '';

    /** @var string Алиас страницы */
    public string $alias;

    /** @var int|null Id страницы */
    public ?int $pageId = null;
}
