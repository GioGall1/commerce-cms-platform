<?php
declare(strict_types=1);

namespace App\Service;


use App\Dto\Requests\Admin\GiftInOrderPromotionRemoveRequest;
use App\Dto\Requests\Admin\GiftInOrderPromotionSaveRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\GiftInOrder;
use App\Entity\Product;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;

/**
 * Сервис для методов API-тега BlackLists
 */
class GiftInOrderPromotionService
{

    private readonly ObjectManager   $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    )
    {
        $this->entityManager   = $managerRegistry->getManager();
    }


    /**
     * Сохранении акции "Подарки при заказе"
     *
     *
     *
     */
    public function saveGiftInOrderPromotion(GiftInOrderPromotionSaveRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        if (!empty($request->id)) {
            $giftInOrder = $this->entityManager->getRepository(GiftInOrder::class)->find($request->id);
        } else {
            $giftInOrder = new GiftInOrder();
        }

        $giftInOrder->setIsActive($request->isActive);
        $giftInOrder->setName($request->name);
        $giftInOrder->setOrderAmountFrom($request->orderAmountFrom);
        $giftInOrder->setOrderAmountTo($request->orderAmountTo);

        try {
            $giftInOrder->getGifts()->clear();
            $giftsIds =  array_unique($request->giftsIds);
            if (!empty($giftsIds)) {
                foreach ($giftsIds as $giftId) {
                    $product = $this->managerRegistry->getRepository(Product::class)->findOneBy(
                        [
                            'id' => $giftId,
                        ]
                    );

                    $giftInOrder->addGift($product);
                }
            }

            $this->entityManager->persist($giftInOrder);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Акция успешно сохранена.';
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->error = $e->getMessage();
            $response->message = $response->error;

        }

        return $response;
    }


    /**
     * Удаление акции "Подарки при заказе"
     *
     *
     */
    public function removeGiftInOrderPromotion(GiftInOrderPromotionRemoveRequest $request): ActionSuccessResponse
    {
        /** @var Product $category */
        $giftInOrder = $this->managerRegistry->getRepository(GiftInOrder::class)->findOneBy(
            [
                'id' => $request->id,
            ]
        );

        try {
            $this->entityManager->remove($giftInOrder);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->status  = true;
            $response->message = 'Акция успешно удалена';
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->error = $e->getMessage();
            $response->message = $response->error;
            $response->status = false;
        }

        return $response;
    }


}
