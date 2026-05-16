<?php

namespace App\Repository;

use App\Entity\Order;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Order|null find($id, $lockMode = null, $lockVersion = null)
 * @method Order|null findOneBy(array $criteria, array $orderBy = null)
 * @method Order[]    findAll()
 * @method Order[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }


    /**
     * Вернуть сумму заказов за год разбитых по месяцам и статусам
     *
     * @param int   $year
     * @param array $orderStatusList
     *
     * @return array
     */
    public function getOrdersSumByStatusAndMonth(int $year, array $orderStatusList = []): array
    {
        if (empty($orderStatusList)) {
            $orderStatusList = Order::STATUSES_LIST;
        }

        $qb = $this->createQueryBuilder('o')
                ->select('MONTH(o.createdAt) as month, COALESCE(SUM(o.totalPrice), 0) AS total, o.status')
                ->where('YEAR(o.createdAt) = :year')
                ->andWhere('o.status IN (:statusList)')->setParameter('statusList', $orderStatusList)
                ->groupBy('month, o.status')
                ->setParameter('year', $year);

        $results = $qb->getQuery()->execute();

        // Формируем массив на основе результатов запроса
        $data = [];
        foreach ($results as $row) {
            $statusKey =  Order::STATUSES[$row['status']];
            $monthKey = (int) $row['month'];
            $totalValue = (int) $row['total'];

            // Добавляем значение в массив
            if (!isset($data[$statusKey])) {
                $data[$statusKey] = [];
            }
            $data[$statusKey][$monthKey] = $totalValue;

            if (!isset($data['total'][$monthKey])) {
                $data['total'][$monthKey] = 0;
            }

            $data['total'][$monthKey] += $totalValue;
        }

        return $data;
    }


    // /**
    //  * @return Order[] Returns an array of Order objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('o.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?Order
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
