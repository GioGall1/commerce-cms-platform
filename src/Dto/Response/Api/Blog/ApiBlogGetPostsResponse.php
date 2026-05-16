<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Blog;


class ApiBlogGetPostsResponse {
    public int $recordsFiltered;
    public int $recordsTotal;
    public array $data;
}
