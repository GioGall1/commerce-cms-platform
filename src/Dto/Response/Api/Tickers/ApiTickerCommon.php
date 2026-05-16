<?php
declare(strict_types=1);

namespace  App\Dto\Response\Api\Tickers;


class ApiTickerCommon {

    public int $id;
    public string $content;
    public bool $isPublished;
    public string $timeOfAction;
}