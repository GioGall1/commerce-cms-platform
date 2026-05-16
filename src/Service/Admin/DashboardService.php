<?php
declare(strict_types=1);

namespace App\Service\Admin;

use _PHPStan_532094bc1\Nette\Utils\DateTime;
use App\Dto\Requests\Admin\ContentCouponRemoveCouponRequest;
use App\Dto\Requests\Admin\ContentCouponSaveCouponRequest;
use App\Dto\Requests\Admin\DashboardGetMonthlyOrderSumsByStatusRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Dto\Response\DashboardGetMonthlyOrderSumsByStatusResponse;
use App\Entity\Coupon;
use App\Entity\Order;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;
use IntlDateFormatter;

class DashboardService
{
    private ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    ) {
        $this->entityManager   = $managerRegistry->getManager();
    }


    /**
     * Вернуть сумму заказов с определенным статусом по месяцам за год
     *
     * @param DashboardGetMonthlyOrderSumsByStatusRequest $request
     *
     * @return DashboardGetMonthlyOrderSumsByStatusResponse
     */
    public function getMonthlyOrderSumsByStatus(DashboardGetMonthlyOrderSumsByStatusRequest $request): DashboardGetMonthlyOrderSumsByStatusResponse
    {
        $ordersMonthSumByStatuses = $this->managerRegistry->getRepository(Order::class)->getOrdersSumByStatusAndMonth($request->year, $request->orderStatus);


        $response = new DashboardGetMonthlyOrderSumsByStatusResponse;
        $response->data = $ordersMonthSumByStatuses;


        return $response;
    }
}
