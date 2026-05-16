<?php
declare(strict_types=1);

namespace App\Service;

use App\Entity\FeedbackMessage;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use App\Dto\Requests\Site\FeedbackFormRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Throwable;


/**
 * Feedback Service
 *
 * Отвечает за обратную связь с пользователями:
 */
class FeedbackService
{
    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry,
        private readonly TransportInterface $mailer
    )
    {
        $this->entityManager   = $this->managerRegistry->getManager();
    }


    /**
     * Отправить на указанный email письмо от посетителя через страницу Контакты
     */
    public function sendFeedbackMessageToEmail(FeedbackFormRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        $email = (new TemplatedEmail())
            ->to('admin@example.test')
            //->cc('cc@example.com')
            //->bcc('bcc@example.com')
            //->replyTo('fabien@example.com')
            //->priority(Email::PRIORITY_HIGH)
            ->subject('Сообщение с сайта Demo Store')
            ->text('Новое сообщение с сайта Demo Store
            ')
            ->htmlTemplate('email/site/new_message.html.twig')
            ->context(
                [
                    'message' => $request,
                ]
            );

        try {
            $this->mailer->send($email);
            $response = new ActionSuccessResponse();
            $response->message = "Сообщение отправлено на email";
        } catch (Throwable $e) {

            $response = new ActionFailedResponse();
            $response->message = 'Не удалось отправить сообщение на email';
            $response->error = $e->getMessage();
        }

        return $response;
    }

    /**
     * Сохранить сообщение из формы обратной связи
     *
     * @param FeedbackFormRequest $request
     *
     * @return ActionFailedResponse|ActionSuccessResponse
     */
    public function saveMessage(FeedbackFormRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        $response = new ActionSuccessResponse();
        $response->message = 'Сообщение сохранено.';
        try {
            $feedbackMessage = new FeedbackMessage;
            //  $feedbackMessage->setUser();
            $feedbackMessage->setName($request->name);
            $feedbackMessage->setMessage($request->message);

            $this->entityManager->persist($feedbackMessage);
            $this->entityManager->flush();
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->message = 'Не удалось записать сообщение в базу данных.';
            $response->error = $e->getMessage();
        }


        return $response;
    }


}
