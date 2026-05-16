<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\SlideRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * Сущность Слайд для Слайдера
 */
#[ORM\Entity(repositoryClass: SlideRepository::class)]
class Slide
{
    /**
     * ID слайда
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    /**
     * Фото слайда
     */
    #[ORM\Column(type: 'string', length: 255)]
    private string $image;

    /**
     * Дата начала публикации слайда
     */
    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?DateTimeImmutable $start_datetime = null;

    /**
     * Дата окончания публикации
     */
    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?DateTimeImmutable $end_datetime = null;

    /**
     * Публикация слайда
     */
    #[ORM\Column(type: 'boolean')]
    private bool $is_published;

    /**
     * Дата создания
     */
    #[ORM\Column(type: 'datetime_immutable', options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => 'Дата создания'])]
    #[Gedmo\Timestampable(on: 'create')]
    private DateTimeImmutable $createdAt;

    /**
     * Дата обновления
     */
    #[ORM\Column(type: 'datetime_immutable', options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => 'Дата обновления'])]
    #[Gedmo\Timestampable(on: 'update')]
    private DateTimeImmutable $updated_at;

    /**
     * URL Слайда
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'Ссылка на страницу'])]
    private ?string $url = '';

    /**
     * Вернуть ID слайда
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Вернуть путь для изображения
     */
    public function getImage(): ?string
    {
        return $this->image;
    }

    /**
     * Установить путь до изображения
     *
     *
     * @return $this
     */
    public function setImage(string $image): self
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Вернуть дата старта показа слайда
     */
    public function getStartDatetime(): ?DateTimeImmutable
    {
        return $this->start_datetime;
    }

    /**
     * Установить дату старта показа слайда
     *
     *
     * @return $this
     */
    public function setStartDatetime(?DateTimeImmutable $start_datetime): self
    {
        $this->start_datetime = $start_datetime;

        return $this;
    }

    /**
     * Вернуть дату окончания показа слайда
     */
    public function getEndDatetime(): ?DateTimeImmutable
    {
        return $this->end_datetime;
    }

    /**
     * Установить дату окончания показа слайда
     *
     *
     * @return $this
     */
    public function setEndDatetime(?DateTimeImmutable $end_datetime): self
    {
        $this->end_datetime = $end_datetime;

        return $this;
    }

    /**
     * Вернуть флаг: Опубликовано
     */
    public function getIsPublished(): ?bool
    {
        return $this->is_published;
    }

    /**
     * Установить флаг Опубликовано
     *
     *
     * @return $this
     */
    public function setIsPublished(bool $is_published): self
    {
        $this->is_published = $is_published;

        return $this;
    }

    /**
     * Вернуть дату создания
     */
    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * Установить дату создания
     *
     *
     * @return $this
     */
    public function setCreatedAt(DateTimeImmutable $created_at): self
    {
        $this->createdAt = $created_at;

        return $this;
    }

    /**
     * Вернуть дату обновления
     */
    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updated_at;
    }

    /**
     * Установить дату обновления
     *
     *
     * @return $this
     */
    public function setUpdatedAt(DateTimeImmutable $updated_at): self
    {
        $this->updated_at = $updated_at;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): self
    {
        $this->url = $url;

        return $this;
    }
}
