<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api;

use Doctrine\ORM\Tools\Pagination\Paginator;

class ApiBrandCommon {

    public int $id;
    public string $name;
    public string $action;
    public string $test;
    public ?string $logo;
    public bool $isPublished;
    public string $alias;


}
