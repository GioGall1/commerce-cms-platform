<?php
declare(strict_types=1);

namespace App\Service\Admin;

use App\Dto\Requests\Admin\ContentCouponRemoveCouponRequest;
use App\Dto\Requests\Admin\ContentCouponSaveCouponRequest;
use App\Dto\Requests\Api\Marketing\Coupons\ApiShopMarketingCouponChangeStatusRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Coupon;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;
use Throwable;

class CouponService {

    private readonly ObjectManager   $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    ) {
        $this->entityManager   = $this->managerRegistry->getManager();
    }


    /**
     * Добавить купон
     *
     *
     */
    public function saveCoupon(ContentCouponSaveCouponRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        if (!empty($request->couponId)) {
            $coupon = $this->entityManager->getRepository(Coupon::class)->find($request->couponId);
        } else {
            $coupon = new Coupon();
        }

        try {
        $coupon->setIsActive($request->isPublished);
        $coupon->setStartDatetime($request->start_datetime);
        $coupon->setEndDatetime($request->end_datetime);
        $coupon->setCode($request->code);
        $coupon->setDiscountAmount($request->discount_amount);


            if (array_key_exists($request->discount_type, Coupon::DISCOUNT_TYPES)) {
                $coupon->setDiscountType($request->discount_type);
            }

            $this->entityManager->persist($coupon);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Купон успешно сохранён';
        } catch (Throwable $e) {
            $response = new ActionFailedResponse();
            $response->message = 'Не удалось сохранить скидочный купон. Проверьте корректность введенных данных.';
            $response->error = $e->getMessage();
        }

        return $response;
    }


    /**
     * Удалить купон
     *
     *
     */
    public function removeCoupon(ContentCouponRemoveCouponRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        $coupon = $this->entityManager->getRepository(Coupon::class)->find($request->couponId);

        if (empty($coupon)) {
            $response = new ActionFailedResponse();
            $response->error = 'Купон не найден';
        } else {
            $this->entityManager->remove($coupon);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Купон успешно удален.';
        }

        return $response;
    }

    /**
     * Поменять статус isActive купона
     *
     * @param ApiShopMarketingCouponChangeStatusRequest $request
     *
     * @return ActionFailedResponse|ActionSuccessResponse
     */
    public function changeStatusIsActive(ApiShopMarketingCouponChangeStatusRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        /** @var Coupon $coupon */
        $coupon = $this->entityManager->getRepository(Coupon::class)->findOneBy([
            'id' => $request->couponId,
        ]);


        try {
            if (!$coupon) {
                throw new Exception('Запрошенный купон не найден');
            }

            $coupon->setIsActive($request->newStatus);

            $this->entityManager->persist($coupon);
            $this->entityManager->flush();

            $response          = new ActionSuccessResponse();
            $response->message = 'Статус активности изменен';
        } catch (Exception $e) {
            $response          = new ActionFailedResponse();
            $response->message = 'Не удалось поменять статус активности купона';
            $response->error   = $e->getMessage();
        }

        return $response;
    }

}
