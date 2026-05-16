<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

class ShopSaveBrandRequest {

    /** @var int|null Id бренда */
    public ?int $brandId = null;

    /** @var bool Статус: Опубликован */
    public bool|int $isPublished = false;

    /** @var string Наименование бренда */
    public string $name;

    /** @var string Алиас бренда */
    public string $alias;

    /** @var string|null Лого бренда */
    public ?string $logo = '';

    public  $logoFilename = null;

    /** @var string|null Описание */
    public ?string $description = '';

    /** @var string|null meta_title бренда */
    public ?string $meta_title = '';

    /** @var string|null meta_description бренда */
    public ?string $meta_description = '';

    /** @var array Теги бренда */
    public array $tags;

}
