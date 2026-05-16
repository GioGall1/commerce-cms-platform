<?php
declare(strict_types=1);

namespace App\Dto\Requests\Site;

class ProductFilterRequest {

    /** @var int|null Текущая страница */
    public ?int $currentPage = null;

    /** @var int Запрашиваемая страница */
    public int $page;

    /** @var array ID категорий для выборки товаров */
    public array $categoryIds = [];

    /** @var array  ID тегов для выборки товаров*/
    public array $tagIds = [];

    /** @var array  ID брендов для выборки товаров*/
    public array $brandIds = [];

    /** @var int|null Цена от */
    public ?int $priceFrom = null;

    /** @var int|null Цена до */
    public ?int $priceTo = null;

    /** @var int Кол-во продуктов на страницу */
    public int $numberProductsPerPage;

    /** @var string Направление сортировки (ASC|DESC) */
    public string $orderBy = 'ASC';

    /** @var ?string Поле сортировки */
    public ?string $sortBy = null;

    public bool $onlyDiscountProducts = false;
}
