<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\PageExtraRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity(repositoryClass: PageExtraRepository::class)]
class PageExtra
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['comment' => 'id Сущности PageExtra'])]
    private int $id;

    /**
     * Адрес сраницы (alias)
     */
    #[ORM\Column(type: 'string', unique: true, options: ['comment' => 'Адрес сраницы'])]
    private ?string $alias = null;

    /**
     * Загловок страницы
     */
    #[ORM\Column(type: 'string', options: ['comment' => 'Загловок страницы'])]
    private ?string $title = null;

    /**
     * Контент страницы
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Контент страницы'])]
    private ?string $body = null;

    /**
     * Сущность Page
     */
    #[ORM\OneToOne(targetEntity: Page::class, inversedBy: 'PageExtra', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private Page $Page;

    /**
     * Meta-title
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'Meta-title страницы'])]
    private ?string $meta_title = null;

    /**
     * Meta-description
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Meta-description страницы'])]
    private ?string $meta_description = null;

    /**
     * Дата создания
     */
    #[ORM\Column(type: 'datetime_immutable', options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => 'Дата создания'])]
    #[Gedmo\Timestampable(on: 'create')]
    private DateTimeImmutable $created_at;

    /**
     * Дата обновления
     */
    #[ORM\Column(type: 'datetime_immutable', options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => 'Дата обновления'])]
    #[Gedmo\Timestampable(on: 'update')]
    private DateTimeImmutable $updated_at;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAlias(): ?string
    {
        return $this->alias;
    }

    public function setAlias(string $alias): self
    {
        $this->alias = $alias;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getBody(): ?string
    {
        return $this->body;
    }

    public function setBody(?string $body): self
    {
        $this->body = $body;

        return $this;
    }

    public function getPage(): Page
    {
        return $this->Page;
    }

    public function setPage(Page $Page): self
    {
        $this->Page = $Page;

        return $this;
    }

    public function getMetaTitle(): ?string
    {
        return $this->meta_title;
    }

    public function setMetaTitle(?string $meta_title): self
    {
        $this->meta_title = $meta_title;

        return $this;
    }

    public function getMetaDescription(): ?string
    {
        return $this->meta_description;
    }

    public function setMetaDescription(?string $meta_description): self
    {
        $this->meta_description = $meta_description;

        return $this;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(DateTimeImmutable $created_at): self
    {
        $this->created_at = $created_at;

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
}
