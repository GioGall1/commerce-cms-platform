<?php
declare(strict_types=1);

namespace App\Event;


use App\Entity\User;
use Symfony\Contracts\EventDispatcher\Event;

/**
 * Событие: Регистрация нового покупателя
 */
class UserRegistrationEvent extends Event
{
    final public const NAME = 'app.user_registration';


    public function __construct(
        /**
         * @var User Покупатель
         */
        private readonly User $user
    )
    {
    }

    /**
     * Вернуть ID заказа
     */
    public function getUser(): User
    {
        return $this->user;
    }
}
