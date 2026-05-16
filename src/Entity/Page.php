<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\PageRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity(repositoryClass: PageRepository::class)]
class Page
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['comment' => 'id Сущности Page'])]
    private int $id;

    /**
     * Состояние страницы (активна/неактивна)
     */
    #[ORM\Column(type: 'boolean', options: ['comment' => 'Состояние страницы'])]
    private bool $isActive;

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
     * Дата удаления
     */
    #[ORM\Column(type: 'datetime_immutable', nullable: true, options: ['comment' => 'Дата удаления'])]
    private ?DateTimeImmutable $deleted_at = null;

    /**
     * Сущность PageExtra
     */
    #[ORM\OneToOne(targetEntity: PageExtra::class, mappedBy: 'Page', cascade: ['persist', 'remove'])]
    private PageExtra $PageExtra;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIsActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(DateTimeImmutable $created_at): self
    {
        $this->createdAt = $created_at;

        return $this;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(DateTimeImmutable $updated_at): self
    {
        $this->updated_at = $updated_at;

        return $this;
    }

    public function getDeletedAt(): ?DateTimeImmutable
    {
        return $this->deleted_at;
    }

    public function setDeletedAt(?DateTimeImmutable $deleted_at): self
    {
        $this->deleted_at = $deleted_at;

        return $this;
    }

    public function getPageExtra(): PageExtra
    {
        return $this->PageExtra;
    }

    public function setPageExtra(PageExtra $PageExtra): self
    {
        $this->PageExtra = $PageExtra;

        return $this;
    }
}
