<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

class ShopSaveCategoryRequest {

    /** @var string Название товара */
    public string $categoryName;

    /** @var bool Статус: Опубликован */
    public bool $isPublished = false;

    /** @var int|null Id категории */
    public ?int $categoryId = null;

    /** @var string|null Описание товара */
    public ?string $categoryDescription = '';

    /** @var string|null Мета-описание */
    public ?string $metaDescription = '';

    /** @var string|null Мета-заголовок */
    public ?string $metaTitle = '';

    /** @var string Алиас страницы */
    public string $alias;
}
