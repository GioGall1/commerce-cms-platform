<?php
declare(strict_types=1);

namespace App\Service\Site;

use App\Dto\Requests\Site\ProductFilterRequest;
use App\Dto\Response\Site\ProductFilterResponse;
use App\Entity\Product;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;


/**
 * Сервис продуктов (сайт)
 */
class ProductService
{
    /** @var int Кол-во товаров на страницу по умолчанию */
    final public const NUM_PRODUCTS_PER_PAGE = 12;
    private readonly ObjectManager   $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry,
    )
    {
        $this->entityManager   = $managerRegistry->getManager();
    }


    /**
     * Вернуть товары согласно параметрами фильтра
     *
     *
     * @throws Exception
     */
    public function filter(ProductFilterRequest $request): ProductFilterResponse
    {
        if (empty($request->numberProductsPerPage)) {
            $request->numberProductsPerPage = self::NUM_PRODUCTS_PER_PAGE;
        }

        $qb = $this->managerRegistry->getRepository(Product::class)->createQueryBuilder('p');
        $qb->where('p.isActive = 1')
           ->andWhere('p.isDeleted = 0')
           ->andWhere('p.availableForPurchase = 1')
           ->andWhere('p.price > 0');

        $qb->leftJoin('p.brand', 'b')->andWhere('b.isPublished = 1');


        if (!empty($request->priceFrom)) {
            if (!empty($request->onlyDiscountProducts)) {
                $qb->andWhere('p.discountedPrice >= :priceFrom')
                   ->setParameter(':priceFrom', $request->priceFrom);
            } else {
                $qb->andWhere('COALESCE(NULLIF(p.discountedPrice, 0), p.price) >= :priceFrom')
                   ->setParameter(':priceFrom', $request->priceFrom);
            }
        }

        if (!empty($request->priceTo)) {
            if (!empty($request->onlyDiscountProducts)) {
                $qb->andWhere('p.discountedPrice <= :priceTo')
                   ->setParameter(':priceTo', $request->priceTo);
            } else {
                $qb->andWhere('COALESCE(NULLIF(p.discountedPrice, 0), p.price) <= :priceTo')
                   ->setParameter(':priceTo', $request->priceTo);
            }
        }


        if (!empty($request->categoryIds)) {
            $qb->andWhere('p.category IN (:categoryIds)')
               ->setParameter('categoryIds', $request->categoryIds);
        }

        if (!empty($request->tagIds)) {
            $qb->leftJoin('p.Tags', 't')
               ->andWhere('t.id IN (:tagIds)')
               ->setParameter('tagIds', $request->tagIds);
        }

        if (!empty($request->brandIds)) {
            $qb
                ->andWhere('p.brand IN (:brandIds)')
                ->setParameter('brandIds', $request->brandIds);
        }

        if (!empty($request->sortBy) ?? $request->sortBy == 'price') {
            $qb->addSelect('CASE WHEN p.discountedPrice > 0 THEN p.discountedPrice ELSE p.price END AS HIDDEN sortField')
               ->orderBy('sortField', $request->orderBy);
        } else {
            $qb->orderBy('p.createdAt', $request->orderBy);
        }




        $response = new ProductFilterResponse();
        $paginator = new \App\Utils\Paginator($qb);

        $response->products = $paginator->pagination($request->page)->getResult();

        $totalPages = $paginator->getLastPage();

        $totalProducts = $totalPages == 1 ? count($paginator->getResult()) : $totalPages * $paginator->getPageSize();

        $response->totalProducts      = $totalProducts;
        $response->totalPages         = $totalPages;
        $response->currentPage        = $request->page;
        $response->nextPage           = $paginator->hasNextPage() ? $request->page + 1 : null;
        $response->numProductsPerPage = $paginator->getPageSize();
        $response->totalShownProducts = $request->page * $request->numberProductsPerPage;
        $response->p = $paginator;


        return $response;
    }


}
