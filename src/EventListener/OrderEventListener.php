<?php
declare(strict_types=1);

namespace App\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use App\Entity\Order;
use App\Event\OrderCreatedEvent;
use App\Message\external1c\NewOrderMessage;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Mime\Email;

class OrderEventListener implements EventSubscriberInterface {

    public function __construct(private readonly TransportInterface $mailer, private readonly MessageBusInterface $messageBus)
    {
    }

    /**
     * Обработка письма клиенту для события Создание заказа
     *
     * TODO: вынести отправку письма куда-нибудь (например в MailerService)
     *
     * @throws TransportExceptionInterface
     */
    public function onOrderCreated(OrderCreatedEvent $event): void
    {
        $order = $event->getOrder();

        // Отправляем Email покупателю о заказе
        $email = (new TemplatedEmail())
            ->to($order->getEmail())
            //->cc('cc@example.com')
            //->bcc('bcc@example.com')
            //->replyTo('fabien@example.com')
            //->priority(Email::PRIORITY_HIGH)
            ->subject('Ваш заказ принят!')
            ->text('Спасибо! Ваш заказ принят!
                Наш менеджер в ближайшее время свяжется с вами для уточнения деталей заказа.
            ')
            ->htmlTemplate('email/site/new_order.html.twig')
            ->context([
                'order' => $order,
            ]);



        $this->mailer->send($email);

        // Интеграция с 1с
        // Добавим сообщение в очередь для отправки заказа в 1с
        //$orderId = $event->getOrder()->getId();
        //$this->messageBus->dispatch(new NewOrderMessage($orderId));
    }
    /**
     * @return array<string, mixed>
     */
    public static function getSubscribedEvents(): array
    {
        return ['app.order_created' => 'onOrderCreated'];
    }
}
