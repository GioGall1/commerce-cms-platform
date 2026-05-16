<?php
declare(strict_types=1);

namespace App\Dto\Requests\Admin;

use DateTimeImmutable;

/**
 * Класс запроса для добавление слайда
 */
class ContentSliderSaveSlideRequest {

    /** @var int|null ID слайда */
    public ?int $slideId = null;

    /** @var string Путь до изображения */
    public string $image;

    /** @var bool Статус слайда (Флаг опубликовано или нет) */
    public bool $isPublished;

    /** @var DateTimeImmutable|null Дата начала показа слайда */
    public ?DateTimeImmutable $start_datetime = null;

    /** @var DateTimeImmutable|null Дата окончания показа слайда */
    public ?DateTimeImmutable $end_datetime = null;

    /** @var string|null Ссылка перехода при клике на слайд */
    public ?string $url = '';
}
