<?php
declare(strict_types=1);

namespace App\Dto\Requests\Site;

class UserRegistrationRequest {

    /** @var string Email -- используется в качестве логина */
    public string $email;

    /** @var string Пароль */
    public string $password;

    /** @var string Подтверждение пароля */
    public string $confirmPassword;

    /** @var bool Согласие на регистрацию с правилам магазина */
    public bool $agreeRules;

    /** @var bool Согласен на обработку персональных данных */
    public bool $agreeNewsletter;
}
