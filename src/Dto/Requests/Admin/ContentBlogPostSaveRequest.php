<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

class ContentBlogPostSaveRequest {

    /** @var string Заголовок */
    public string $title;

    /** @var bool Статус: Опубликован */
    public bool|int $isPublished = true;

    /** @var string|null Контент страницы (тело) */
    public ?string $body = '';

    /** @var string Алиас страницы */
    public string $alias;

    /** @var string|null Изображение */
    public ?string $image = '';

    /** @var int|null Id страницы */
    public ?int $postId = null;

    /** @var array Теги товара */
    public array $tags;
}
