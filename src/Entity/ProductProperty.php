<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\ProductPropertyRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use JetBrains\PhpStorm\Pure;

/**
 * Свойства товара
 */
#[ORM\Entity(repositoryClass: ProductPropertyRepository::class)]
class ProductProperty
{
    /**
     * Идентификатор свойства товара
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    /**
     * Название свойства товара
     */
    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    /**
     * Статус свойства
     */
    #[ORM\Column(type: 'boolean')]
    private bool $isActive = true;

    /**
     * Товары
     */
    #[ORM\ManyToMany(targetEntity: Product::class, inversedBy: 'productProperties')]
    private Collection $Products;

    /**
     * Категории в которых доступно свойство
     */
    #[ORM\ManyToMany(targetEntity: Category::class, inversedBy: 'AvailableProperties')]
    private Collection $AvailableForCategories;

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

    #[ORM\OneToMany(mappedBy: 'ProductProperty', targetEntity: ProductPropertyValue::class)]
    private Collection $productPropertyValules;



    #[Pure] public function __construct()
    {
        $this->Products               = new ArrayCollection();
        $this->AvailableForCategories = new ArrayCollection();
        $this->productPropertyValules = new ArrayCollection();
    }

    /**
     * Вернуть ID
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Вернуть название свойства
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * Установить название свойства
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
     *
     * @return $this
     */
    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * Вернуть товары
     *
     * @return Collection|Product[]
     */
    public function getProducts(): Collection
    {
        return $this->Products;
    }

    /**
     * Добавить товар
     *
     *
     * @return $this
     */
    public function addProduct(Product $product): self
    {
        if (!$this->Products->contains($product)) {
            $this->Products[] = $product;
        }

        return $this;
    }

    /**
     * Удалить товар
     *
     *
     * @return $this
     */
    public function removeProduct(Product $product): self
    {
        $this->Products->removeElement($product);

        return $this;
    }

    /**
     * Вернуть категории в которых доступно свойство
     *
     * @return Collection|Category[]
     */
    public function getAvailableForCategories(): Collection
    {
        return $this->AvailableForCategories;
    }

    /**
     * Добавить категорию в которой доступно свойство
     *
     *
     * @return $this
     */
    public function addAvailableForCategory(Category $availableForCategory): self
    {
        if (!$this->AvailableForCategories->contains($availableForCategory)) {
            $this->AvailableForCategories[] = $availableForCategory;
        }

        return $this;
    }

    /**
     * Удалить категорию в которой доступно свойство
     *
     *
     * @return $this
     */
    public function removeAvailableForCategory(Category $availableForCategory): self
    {
        $this->AvailableForCategories->removeElement($availableForCategory);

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

    /**
     * @return Collection|ProductPropertyValue[]
     */
    public function getProductPropertyValules(): Collection
    {
        return $this->productPropertyValules;
    }

    public function addProductPropertyValule(ProductPropertyValue $productPropertyValule): self
    {
        if (!$this->productPropertyValules->contains($productPropertyValule)) {
            $this->productPropertyValules[] = $productPropertyValule;
            $productPropertyValule->setProductProperty($this);
        }

        return $this;
    }

    public function removeProductPropertyValule(ProductPropertyValue $productPropertyValule): self
    {
        if ($this->productPropertyValules->removeElement($productPropertyValule)) {
            // set the owning side to null (unless already changed)
            if ($productPropertyValule->getProductProperty() === $this) {
                $productPropertyValule->setProductProperty(null);
            }
        }

        return $this;
    }

}
