<?php
declare(strict_types=1);

namespace  App\Dto\Response\Site;

use Doctrine\ORM\Tools\Pagination\Paginator;

class ProductFilterResponse {

    /** @var int Текущая страница */
    public int $currentPage;

    /** @var int Следующая страница */
    public ?int $nextPage = null;

    /** @var int Предыдущая страница */
    public int $prevPage;

    /** @var int Всего страниц */
    public int $totalPages;

    /** @var int Всего найдено продуктов */
    public int $totalProducts;

    /** @var int Кол-во продуктов на страницу */
    public int $numProductsPerPage;

    /** @var string Отрендеринный шаблон */
    public string $html;

    /** @var Paginator|null  Продукты */
    public $products;

    /** @var int Всего выведено (показано) продуктов */
    public int $totalShownProducts;

    /** @var string|false Пагинация */
    public string|false $pagination;

}
