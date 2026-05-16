<?php

namespace App\Entity;

use App\Repository\TickerRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Сущность бегущей строки
 */
#[ORM\Entity(repositoryClass: TickerRepository::class)]
class Ticker
{
    /**
     * ID Бегущей строки
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private $id;

    /**
     * Запись текущей строки
     */
    #[ORM\Column(type: 'string', length: 255)]
    private ?string $content = null;

    /**
     * Бегущая строка опубликована
     */
    #[ORM\Column(type: 'boolean')]
    private ?bool $isPublished = null;

    /**
     * Начало публикации бегущей строки
     */
    #[ORM\Column(type: 'datetime_immutable', nullable: true, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => 'Дата создания'])]
    private ?\DateTimeImmutable $startDatetime = null;

    /**
     * Окончание публикации бегущей строки
     */
    #[ORM\Column(type: 'datetime_immutable', nullable: true, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => 'Дата обновления'])]
    private ?\DateTimeImmutable $end_datetime = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;

        return $this;
    }

    public function getIsPublished(): ?bool
    {
        return $this->isPublished;
    }

    public function setIsPublished(bool $isPublished): self
    {
        $this->isPublished = $isPublished;

        return $this;
    }

    public function getStartDatetime(): ?\DateTimeImmutable
    {
        return $this->startDatetime;
    }

    public function setStartDatetime(?\DateTimeImmutable $startDatetime): self
    {
        $this->startDatetime = $startDatetime;

        return $this;
    }

    public function getEndDatetime(): ?\DateTimeImmutable
    {
        return $this->end_datetime;
    }

    public function setEndDatetime(?\DateTimeImmutable $end_datetime): self
    {
        $this->end_datetime = $end_datetime;

        return $this;
    }

    /**
     * Вернуть дату показа бегущей строки
     *
     * @return string
     */
    public function getTimeOfAction(): string
    {
        $str = '';
        if ($this->getStartDateTime() !== null) {
            $str .= 'с ' . $this->getStartDateTime()->format('Y-m-d');
        }

        if ($this->getEndDateTime() !== null) {
            $str .= ' до '. $this->getEndDateTime()->format('Y-m-d');
        }

        return $str;
    }
}
