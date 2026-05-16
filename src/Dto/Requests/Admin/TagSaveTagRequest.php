<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

class TagSaveTagRequest
{
    /** @var string Название тега */
    public string $name;

    /** @var string Алиас страницы */
    public string $alias;

    /** @var string|null Meta-Description */
    public ?string $metaDescription = '';

    /** @var string|null Meta-Title */
    public ?string $metaTitle = '';

    /** @var int|null Id бренда */
    public ?int $tagId = null;

    /** @var bool Id бренда */
    public bool $isActive = true;


}
