<?php
declare(strict_types=1);
namespace App\Repository;

use App\Entity\Product;
use App\Entity\Tag;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Product|null find($id, $lockMode = null, $lockVersion = null)
 * @method Product|null findOneBy(array $criteria, array $orderBy = null)
 * @method Product[]    findAll()
 * @method Product[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProductRepository extends ServiceEntityRepository
{

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * Вернуть продукты по тегу.
     *
     * @param Tag[] $Tags Массив тегов для выборки продуктов
     * @param int|null $maxResult Сколько продуктов вывести
     * @return Product[] Массив Product
     */
    public function getProductsByTags(array|Collection $Tags, ?int $maxResult = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->select()
            ->leftJoin('p.Tags', 't')
            ->where('t.id IN (:Tags)')
            ->andWhere('p.isActive = 1')
            ->setParameter('Tags', $Tags);

        if (!empty($maxResult)) {
            $qb->setMaxResults($maxResult);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Вернуть активные случайные товары со скидкой
     *
     *
     * @return array|Product[]
     */
    public function getRandomDiscountProducts(int $maxResult): mixed
    {
        $qb = $this->createQueryBuilder('p')
            ->select('p.id')
            ->leftJoin('p.brand', 'b')
            ->andWhere('b.isPublished = 1')
            ->andWhere('p.discount_percent > 0')
            ->andWhere('p.isActive = 1')
            ->andWhere('p.availableForPurchase = 1');

        $discountProductsIds = $qb->getQuery()->getSingleColumnResult();


        if (count($discountProductsIds) < 1) {
            return [];
        }

        shuffle($discountProductsIds);
        $n = count($discountProductsIds) >= $maxResult ? $maxResult : count($discountProductsIds);

        $discountProductsIds = array_rand(array_flip($discountProductsIds), $n);

        return $qb
            ->select('p')
            ->setMaxResults($maxResult)
            ->where('p.id IN (:productIds)')
            ->setParameter('productIds', $discountProductsIds)
            ->getQuery()
            ->getResult();

    }

    /**
     * Вернуть все активные случайные товары
     *
     *
     * @return array|Product[]
     */
    public function getRandomProducts(int $maxResult): mixed
    {
        $qb = $this->createQueryBuilder('p')
                   ->select('p.id')
                   ->leftJoin('p.brand', 'b')
                   ->andWhere('b.isPublished = 1')
                   ->andWhere('p.isActive = 1')
                   ->andWhere('p.availableForPurchase = 1');

        $randomProductsIds = $qb->getQuery()->getSingleColumnResult();

        if (count($randomProductsIds) < 1) {
            return [];
        }

        shuffle($randomProductsIds);
        $n = min(count($randomProductsIds), $maxResult);

        $discountProductsIds = array_rand(array_flip($randomProductsIds), $n);

        return $qb
            ->select('p')
            ->setMaxResults($maxResult)
            ->where('p.id IN (:productIds)')
            ->setParameter('productIds', $discountProductsIds)
            ->getQuery()
            ->getResult();

    }

    /**
     * Вернуть активные товары без скидки
     *
     *
     */
    public function getRandomProductsWithoutDiscountProducts(int $maxResult): mixed
    {
        $qb = $this->createQueryBuilder('p')
            ->select('p.id')
            ->leftJoin('p.brand', 'b')
            ->andWhere('b.isPublished = 1')
            ->andWhere('p.discount_percent = 0')
            ->andWhere('p.isActive = 1')
            ->andWhere('p.availableForPurchase = 1');

        $noDiscountProductsIds = $qb->getQuery()->getSingleColumnResult();


        if (count($noDiscountProductsIds) < 1) {
            return [];
        }


        return $qb
            ->select('p')
            ->setMaxResults($maxResult)
            ->where('p.id IN (:productIds)')
            ->setParameter('productIds', $noDiscountProductsIds)
            ->getQuery()
            ->getResult();

    }

    /**
     * Количество всех товаров
     *
     * @return float|int|mixed|string
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    public function getAmountProduct()
    {
        $qb = $this->createQueryBuilder('p');
        return $qb
            ->select('count(p.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Вернуть количество опубликованных товаров
     *
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    public function getAmountActiveProduct(): ?int
    {
        $qb = $this->createQueryBuilder('p');
        return (int) $qb
            ->select('count(p.id)')
            ->andWhere('p.isActive = 1')
            ->getQuery()
            ->getSingleScalarResult();
    }


    /**
     * Вернуть количество товаров со скидкой
     *
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    public function getAmountDiscountProduct(): ?int
    {
        $qb = $this->createQueryBuilder('p');
        return (int) $qb
            ->select('count(p.id)')
            ->andWhere('p.discount_percent > 0')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Вернуть количество товаров со скидкой
     *
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    public function getNumProductsAvailableForPurchase(): ?int
    {
        $qb = $this->createQueryBuilder('p');
        return (int) $qb
            ->select('count(p.id)')
            ->andWhere('p.availableForPurchase = 1')
            ->getQuery()
            ->getSingleScalarResult();
    }


    /**
     * Вернуть количество товаров со скидкой доступных к покупке
     *
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    public function getNumDiscountProductsAvailableForPurchase(): ?int
    {
        $qb = $this->createQueryBuilder('p');
        return (int) $qb
            ->select('count(p.id)')
            ->andWhere('p.availableForPurchase = 1')
            ->andWhere('p.isActive = 1')
            ->andWhere('p.discount_percent > 0')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getNewProducts($maxResult)
    {
        $qb = $this->createQueryBuilder('p')
            ->select('p')
            ->leftjoin('p.brand', 'b')
            ->andWhere('b.isPublished = 1')
            ->andWhere('p.isActive = 1')
            ->andWhere('p.availableForPurchase = 1')
        ->orderBy('p.createdAt','ASC')
        ->setMaxResults($maxResult);

        return $qb->getQuery()->getResult();
    }
    // /**
    //  * @return Page[] Returns an array of Page objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('p.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?Page
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
