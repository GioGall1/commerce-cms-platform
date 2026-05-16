<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Blog;


use DateTimeImmutable;

class ApiPostCommon {

    public int $id;
    public string $title;
    public bool $isPublished;
    public string $createdAt;
    public DateTimeImmutable $updatedAt;
    public string $alias;
}