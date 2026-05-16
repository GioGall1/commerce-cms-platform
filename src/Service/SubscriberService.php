<?php
declare(strict_types=1);

namespace App\Service;

use Symfony\Bundle\SecurityBundle\Security;
use App\Dto\Requests\Admin\SubscribeAddRequest;
use App\Dto\Requests\Admin\SubscriberRemoveRequest;
use App\Dto\Requests\Site\SubscribeFormRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Subscriber;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;
use Symfony\Component\HttpFoundation\RequestStack;


/**
 * Subscriber Service
 *
 * Отвечает за работу с подписками
 */
class SubscriberService
{
    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry,
        private readonly Security        $security,
        private readonly RequestStack    $requestStack,
    )
    {
        $this->entityManager   = $managerRegistry->getManager();
    }


    /**
     * Добавить подписчика
     *
     *
     */
    public function addSubscriber(SubscribeAddRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        $subscriber = $this->entityManager->getRepository(Subscriber::class)->findOneBy([
            'email' => $request->email,
        ]);

        if ($subscriber) {
            $response = new ActionFailedResponse(); // может ActionFailedResponse ?
            $response->message = 'Вы уже подписаны!';

        } else {
            $subscriber = new Subscriber();
            $subscriber->setEmail($request->email);
            $subscriber->setEmailConfirmed($request->isEmailConfirmated);
            $subscriber->setIsActive($request->isActive);

            $response = $this->saveSubscriber($subscriber);
            $response->addedNewEntity = true;
        }

        return $response;

    }

    public function editSubscriber(SubscribeAddRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        $subscriber = $this->entityManager->getRepository(Subscriber::class)->findOneBy([
            'id' => $request->subscriberId,
        ]);

        if (!$subscriber) {
            $response = new ActionFailedResponse(); // todo: поменять на точный код ответа
            $response->message = 'Подписка не найдена!';
        } else {
            $subscriber->setEmail($request->email);
            $subscriber->setIsActive($request->isActive);
            $subscriber->setEmailConfirmed($request->isEmailConfirmated);

            $response = $this->saveSubscriber($subscriber);
        }

        return $response;
    }


    public function saveSubscriber(Subscriber $subscriber) :ActionFailedResponse|ActionSuccessResponse
    {
        try {
            $this->entityManager->persist($subscriber);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Подписка успешно сохранена.';
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->error = $e->getMessage();
            $response->message = 'Произошла ошибка. Пожалуйста, попробуйте позже еще раз.';
        }

        return $response;
    }

    /**
     * Удалить подписку
     *
     *
     */
    public function removeSubscriber(SubscriberRemoveRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        /** @var Subscriber $subscriber */
        $subscriber = $this->managerRegistry->getRepository(Subscriber::class)->findOneBy(
            [
                'id' => $request->subscriberId,
            ]
        );

        if (empty($subscriber)) {
            $response = new ActionFailedResponse();
            $response->error = 'Не удалось найти запрашиваемую подписку.';
            $response->message = 'Такой подписки не существует.';
        } else {
            $this->entityManager->remove($subscriber);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Подписка удалена.';
        }

        return $response;
    }


}