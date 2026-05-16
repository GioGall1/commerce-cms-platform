<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\TagRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use JetBrains\PhpStorm\Pure;

/**
 * Тег
 */
#[ORM\Entity(repositoryClass: TagRepository::class)]
class Tag
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(type: 'boolean')]
    private bool $isActive = true;

    #[ORM\Column(type: 'string', length: 255)]
    private string $alias;

    #[ORM\ManyToMany(targetEntity: Product::class, mappedBy: 'Tags', fetch: 'EXTRA_LAZY')]
    private Collection $Products;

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
     * Meta-title
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'Meta-title страницы'])]
    private ?string $meta_title = null;

    /**
     * Meta-description
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Meta-description страницы'])]
    private ?string $meta_description = null;


    #[Pure] public function __construct()
    {
        $this->Products = new ArrayCollection();
    }

    /**
     * Посты из блога
     *
     * @var Collection
     */
    #[ORM\ManyToMany(targetEntity: Post::class, mappedBy: 'tags', fetch: 'EXTRA_LAZY')]
    private Collection $posts;

    /**
     * Бренды
     *
     * @var Collection
     */
    #[ORM\ManyToMany(targetEntity: Brand::class, mappedBy: 'tags', fetch: 'EXTRA_LAZY')]
    private Collection $brands;

    /**
     * Вернуть ID
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Вернуть название
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * Установить название
     *
     * @return $this
     */
    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Вернуть флаг активности
     */
    public function getIsActive(): ?bool
    {
        return $this->isActive;
    }

    /**
     * Установить флаг активности
     *
     * @return $this
     */
    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * Вернуть алиас
     */
    public function getAlias(): ?string
    {
        return $this->alias;
    }

    /**
     * Установить алиас
     *
     * @return $this
     */
    public function setAlias(string $alias): self
    {
        $this->alias = $alias;

        return $this;
    }

    /**
     * @return Collection|Product[]
     */
    public function getProducts(): Collection
    {
        return $this->Products;
    }

    public function addProduct(Product $product): self
    {
        if (!$this->Products->contains($product)) {
            $this->Products[] = $product;
            $product->addTag($this);
        }

        return $this;
    }

    public function removeProduct(Product $product): self
    {
        if ($this->Products->removeElement($product)) {
            $product->removeTag($this);
        }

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
     * @return Collection
     */
    public function getPosts(): Collection
    {
        return $this->posts;
    }

    /**
     * @return Collection
     */
    public function getBrands(): Collection
    {
        return $this->brands;
    }


}
