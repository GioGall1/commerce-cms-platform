<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

/**
 * Запрос  на удаление страницы
 */
class ContentPageRemoveRequest {

    /** @var int Id страницы */
    public int $pageId;
}
