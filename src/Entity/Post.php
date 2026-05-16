<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\PostRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use JetBrains\PhpStorm\Pure;

/**
 * Сущность записи в блоге
 */
#[ORM\Entity(repositoryClass: PostRepository::class)]
class Post
{
    /**
     * Идентификатор поста
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['comment' => 'ID записи'])]
    private int $id;

    /**
     * Статус записи
     *  true - опубликовано, false - не опубликовано
     */
    #[ORM\Column(type: 'boolean', options: ['comment' => 'Флаг публикации'])]
    private bool $isActive;

    /**
     * Адрес страницы (alias)
     */
    #[ORM\Column(type: 'string', unique: true, options: ['comment' => 'Адрес сраницы'])]
    private ?string $alias = null;

    /**
     * Заголовок записи
     */
    #[ORM\Column(type: 'string', options: ['comment' => 'Загловок записи'])]
    private ?string $title = null;

    /**
     * Контент (тело записи)
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Контент (тело записи)'])]
    private ?string $body = null;

    /**
     * Meta-title
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'Meta-title записи'])]
    private ?string $meta_title = null;

    /**
     * Meta-description
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Meta-description записи'])]
    private ?string $meta_description = null;

    /**
     * Картинка для карточки поста
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'Картинка для карточки поста'])]
    private ?string $image = null;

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
     * Теги
     *
     * @var Collection
     */
    #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'posts', fetch: 'EXTRA_LAZY')]
    private Collection $tags;

    #[Pure] public function __construct()
    {
        $this->tags = new ArrayCollection();
    }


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

    /**
     * Вернуть картинку для карточки поста
     */
    public function getImage(): ?string
    {
        return $this->image;
    }

    /**
     * Установить картинку для карточки поста
     */
    public function setImage(?string $image): void
    {
        $this->image = $image;
    }

    /**
     * Вернуть теги поста
     *
     * @return Collection|Tag[]
     */
    public function getTags(): Collection
    {

        return $this->tags;
    }

    /**
     * Добавить тег
     *
     *
     * @return $this
     */
    public function addTag(Tag $tag): self
    {
        if (!$this->tags->contains($tag)) {
            $this->tags[] = $tag;
        }

        return $this;
    }

    /**
     * Удалить тег
     *
     *
     * @return $this
     */
    public function removeTag(Tag $tag): self
    {
        $this->tags->removeElement($tag);

        return $this;
    }

}
