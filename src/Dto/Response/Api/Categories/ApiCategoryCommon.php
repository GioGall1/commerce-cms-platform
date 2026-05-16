<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Categories;


class ApiCategoryCommon {

    public int $id;
    public string $name;
    public string $alias;
    public bool $isPublished;
}