<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

class ShopSaveProductRequest {

    /** @var string Название товара */
    public string $productName;

    /** @var string|null Артикул товара */
    public ?string $sku = null;

    /** @var int|null Id бренда */
    public ?int $productId = null;

    /** @var bool Статус: Опубликован */
    public bool $isActive;

    /** @var bool Статус: Доступен для покупки */
    public bool $availableForPurchase;


    /** @var string|null Фотографии товара */
    public ?string $productImage1 = null;
    /** @var string|null Фотографии товара */
    public ?string $productImage2 = null;
    /** @var string|null Фотографии товара */
    public ?string $productImage3 = null;

    /** @var int Текущая цена */
    public int $price;

    /** @var ?int Цена со скидкой, если есть */
    public ?int $discountedPrice;

    /** @var int Id бренда */
    public int $brandId;

    /** @var int|null Размер скидки */
    public ?int $discountPercent = 0;

    /** @var int Id категории */
    public int $categoryId;

    /** @var string|null Описание товара */
    public ?string $description = '';

    /** @var string|null Описание товара */
    public ?string $composition = '';

    /** @var string|null Описание товара */
    public ?string $effect = '';

    /** @var string|null Описание товара */
    public ?string $texture = '';

    /** @var string|null Описание товара */
    public ?string $methodOfApplying = '';

    /** @var string|null Описание товара */
    public ?string $result = '';


    /** @var string Мета-описание */
    public string $metaDescription;

    /** @var string Мета-заголовок */
    public string $metaTitle;

    /** @var string Алиас страницы */
    public string $alias;

    /** @var array Теги товара */
    public array $tags;

    /** @var array Свойства товара */
    public array $product_properties;


}
