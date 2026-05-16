<?php
declare(strict_types=1);


namespace App\Service\Admin;

use App\Dto\Requests\Admin\ContentSaveTickerRequest;
use App\Dto\Requests\Admin\ContentTickerRemoveTickerRequest;
use App\Dto\Requests\Api\Tickers\ApiTickerChangeStatusRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Ticker;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;

class TickerService
{

    private readonly ObjectManager   $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    )
    {
        $this->entityManager   = $this->managerRegistry->getManager();
    }


    /**
     * Добавить бегущую строку
     *
     *
     */
    public function saveTicker(ContentSaveTickerRequest $request): ActionSuccessResponse
    {
        if (!empty($request->tickerId)) {
            $ticker = $this->entityManager->getRepository(Ticker::class)->find($request->tickerId);
        } else {
            $ticker = new Ticker();
        }

        $ticker->setContent($request->content);
        $ticker->setIsPublished($request->isPublished);
        $ticker->setStartDatetime($request->start_datetime);
        $ticker->setEndDatetime($request->end_datetime);

        try {
            $this->entityManager->persist($ticker);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Бегущая строка успешно сохранена.';
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->error = $e->getMessage();
        }

        return $response;
    }

    /**
     * Удалить Бегущую строку
     */
    public function removeTicker(ContentTickerRemoveTickerRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        $ticker = $this->entityManager->getRepository(Ticker::class)->find($request->tickerId);

        if (empty($ticker)) {
            $response = new ActionFailedResponse();
            $response->error = 'Бегущая строка не найдена';
        } else {
            $this->entityManager->remove($ticker);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Бегущая строка успешно удалена.';
        }

        return $response;
    }

    /**
     * Поменять статус isActive тикера (бегущей строки)
     *
     * @param ApiTickerChangeStatusRequest $request
     *
     * @return ActionFailedResponse|ActionSuccessResponse
     */
    public function changeStatusIsActive(ApiTickerChangeStatusRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        /** @var Ticker $ticker */
        $ticker = $this->entityManager->getRepository(Ticker::class)->findOneBy([
            'id' => $request->tickerId,
        ]);


        try {
            if (!$ticker) {
                throw new Exception('Запрошенный тикер не найден');
            }

            $ticker->setIsPublished($request->newStatus);

            $this->entityManager->persist($ticker);
            $this->entityManager->flush();

            $response          = new ActionSuccessResponse();
            $response->message = 'Статус активности изменен';
        } catch (Exception $e) {
            $response          = new ActionFailedResponse();
            $response->message = 'Не удалось поменять статус активности тикера';
            $response->error   = $e->getMessage();
        }

        return $response;
    }


}

