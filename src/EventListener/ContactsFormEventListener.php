<?php
declare(strict_types=1);

namespace App\EventListener;

use App\Service\FeedbackService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use App\Event\SendMessageEvent;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\Transport\TransportInterface;


/**
 * Прослушиватель событий Пользователя
 */
class ContactsFormEventListener implements EventSubscriberInterface {

    public function __construct(private readonly TransportInterface $mailer,
    private readonly  FeedbackService $feedbackService,
    )
    {
    }

    /**
     * Обработка письма клиенту для события Создание заказа
     *
     * TODO: вынести отправку письма куда-нибудь (например в MailerService)
     *
     * @throws TransportExceptionInterface
     */
    public function onSendMessage(SendMessageEvent $event): void
    {
//        $feedbackFormRequest = null;
//        $this->feedbackService->sendContactFormEmails($feedbackFormRequest);


        $message = $event->getMessage();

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
                    'message' => $message,
                ]
            );

        $this->mailer->send($email);
    }
    /**
     * @return array<string, mixed>
     */
    public static function getSubscribedEvents(): array
    {
        return ['app.send_message' => 'onSendMessage'];
    }
}
