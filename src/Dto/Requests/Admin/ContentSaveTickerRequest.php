<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

use DateTimeImmutable;

/**
 * Класс запроса для добавление бегущей строки
 */
class ContentSaveTickerRequest {

    /** @var int|null ID слайда */
    public ?int $tickerId = null;

    /** @var string Тест бегущей строки */
    public string $content;

    /** @var bool Статус слайда (Флаг опубликовано или нет) */
    public bool $isPublished;

    /** @var DateTimeImmutable|null Дата начала показа бегущей строки */
    public ?DateTimeImmutable $start_datetime = null;

    /** @var DateTimeImmutable|null Дата окончания бегущей строки */
    public ?DateTimeImmutable $end_datetime = null;

}
