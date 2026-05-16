<?php
declare(strict_types=1);
namespace App\Repository;

use App\Entity\PageExtra;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method PageExtra|null find($id, $lockMode = null, $lockVersion = null)
 * @method PageExtra|null findOneBy(array $criteria, array $orderBy = null)
 * @method PageExtra[]    findAll()
 * @method PageExtra[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PageExtraRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PageExtra::class);
    }

    // /**
    //  * @return PageExtra[] Returns an array of PageExtra objects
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
    public function findOneBySomeField($value): ?PageExtra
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
