<?php

namespace App\Repository;

use App\Entity\Slide;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Slide|null find($id, $lockMode = null, $lockVersion = null)
 * @method Slide|null findOneBy(array $criteria, array $orderBy = null)
 * @method Slide[]    findAll()
 * @method Slide[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SlideRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Slide::class);
    }


    public function getActiveSlides($currentDate)
    {
        $qb = $this->createQueryBuilder('s')
            ->andWhere("s.start_datetime <= :currentDate OR s.start_datetime  is  null")
            ->andWhere('s.end_datetime >= :currentDate OR s.end_datetime is null')
            ->setParameter('currentDate', $currentDate->format('Y-m-d'))
            ->andWhere('s.is_published = 1')
            ->orderBy("s.createdAt", "DESC");


        return $qb->getQuery()->getResult();
    }

    // /**
    //  * @return Slide[] Returns an array of Slide objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('s.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?Slide
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
