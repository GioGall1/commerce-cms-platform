<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\BrandRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity(repositoryClass: BrandRepository::class)]
#[Vich\Uploadable]
class Brand
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['comment' => 'id бренда'])]
    private readonly int $id;

    /**
     * Наименование бренда
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'Состояние страницы'])]
    private string $name;

    /**
     * Адрес бренда (алиас)
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'Адрес бренда (алиас)'])]
    private string $alias;


    // NOTE: This is not a mapped field of entity metadata, just a simple property.
    #[Vich\UploadableField(mapping: 'storage_brands_logo', fileNameProperty: 'logo')]
    private ?File $imageFile;

    /**
     * Логотип бренда
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'Логотип бренда'])]
    private ?string $logo = null;


    /**
     * Описание бренда
     */
    #[ORM\Column(type: 'string', length: 1500, nullable: true, options: ['comment' => 'Описание бренда'])]
    private ?string $description = null;

    /**
     * Состояние бренда (актив/неактив)
     */
    #[ORM\Column(type: 'boolean', options: ['comment' => 'Состояние бренда'])]
    private bool $isPublished;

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
     * Дата обновления
     */
    #[ORM\Column(type: 'datetime_immutable', options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => 'Дата обновления'])]
    #[Gedmo\Timestampable(on: 'update')]
    private DateTimeImmutable $updatedAt;

    /**
     * Дата создания
     */
    #[ORM\Column(type: 'datetime_immutable', options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => 'Дата создания'])]
    #[Gedmo\Timestampable(on: 'create')]
    private DateTimeImmutable $createdAt;

    #[ORM\OneToMany(mappedBy: 'brand', targetEntity: Product::class)]
    private Collection $products;

    /**
     * Теги
     *
     * @var Collection
     */
    #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'brands', fetch: 'EXTRA_LAZY')]
    private Collection $tags;

    public function __construct()
    {
        $this->products = new ArrayCollection();
        $this->tags     = new ArrayCollection();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): self
    {
        $this->logo = $logo;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getIsPublished(): bool
    {
        return $this->isPublished;
    }

    public function setIsPublished(bool $isPublished): self
    {
        $this->isPublished = $isPublished;

        return $this;
    }

    public function getAlias(): string
    {
        return $this->alias;
    }

    public function setAlias(string $alias): self
    {
        $this->alias = $alias;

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
        return $this->createdAt;
    }

    public function setCreatedAt(DateTimeImmutable $created_at): self
    {
        $this->createdAt = $created_at;

        return $this;
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(DateTimeImmutable $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function setImageFile(?File $imageFile): void
    {
        $this->imageFile = $imageFile;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getImageFile(): ?File
    {
        return $this->imageFile ?? null;
    }

    /**
     * @return Collection
     */
    public function getProducts(): Collection
    {
        return $this->products;
    }

    /**
     * @param Collection $products
     */
    public function setProducts(Collection $products): void
    {
        $this->products = $products;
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
