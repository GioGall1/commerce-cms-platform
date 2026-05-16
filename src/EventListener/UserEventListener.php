<?php
declare(strict_types=1);

namespace App\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use App\Event\UserRegistrationEvent;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\Transport\TransportInterface;


/**
 * Прослушиватель событий Пользователя
 */
class UserEventListener implements EventSubscriberInterface {

    public function __construct(private readonly TransportInterface $mailer)
    {
    }

    /**
     * Обработка письма клиенту для события Создание заказа
     *
     * TODO: вынести отправку письма куда-нибудь (например в MailerService)
     *
     * @throws TransportExceptionInterface
     */
    public function onUserRegistration(UserRegistrationEvent $event): void
    {
        $user = $event->getUser();

        $email = (new TemplatedEmail())
            ->to($user->getEmail())
            //->cc('cc@example.com')
            //->bcc('bcc@example.com')
            //->replyTo('fabien@example.com')
            //->priority(Email::PRIORITY_HIGH)
            ->subject('Demo Store - Подтверждение электронной почты')
            ->text('Вы успешно зарегистрировались в Demo Store.
                Пожалуйста, подтвердите электронную почту для завершения регистрации перейдя по ссылке:
            ')
            ->htmlTemplate('email/site/registration.html.twig')
            ->context([
                'user' => $user,
            ]);

        $this->mailer->send($email);
    }
    /**
     * @return array<string, mixed>
     */
    public static function getSubscribedEvents(): array
    {
        return ['app.user_registration' => 'onUserRegistration'];
    }
}
