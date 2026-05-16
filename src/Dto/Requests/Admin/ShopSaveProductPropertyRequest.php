<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

class ShopSaveProductPropertyRequest
{
    /** @var string Название свойства товара */
    public string $name;

    public ?int $productPropertyId = null;

    /** @var bool Статус */
    public bool $isActive = true;

    /** @var array|null Категории в которых доступно свойство */
    public ?array $categoryIds;
}
