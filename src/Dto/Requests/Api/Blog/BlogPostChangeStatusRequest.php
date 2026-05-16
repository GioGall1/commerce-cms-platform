<?php
declare(strict_types=1);

namespace  App\Dto\Requests\Api\Blog;


/**
 * Ответ на запрос изменения статуса активности категории
 */
class BlogPostChangeStatusRequest {
    public int $postId;

    /** @var bool Новый статус */
    public bool $newStatus;

    /** @var bool Старый статус */
    public bool $oldStatus;
}