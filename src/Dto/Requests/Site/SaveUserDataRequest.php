<?php
declare(strict_types=1);

namespace App\Dto\Requests\Site;

/**
 * Запрос сохранения пользовательских данных
 */
class SaveUserDataRequest {
    public string $email;
    public string $fio;
    public string $phone;
}