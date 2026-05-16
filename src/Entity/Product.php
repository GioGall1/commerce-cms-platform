<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\ProductRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use JetBrains\PhpStorm\Pure;
use JsonSerializable;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Товар \ продукт
 */
#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product implements JsonSerializable
{
    /**
     * Id товара
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['comment' => 'id товара'])]
    private int $id;

    /**
     * ID товара в 1с (GUID)
     */
    #[ORM\Column(type: 'string', nullable: true, options: ['comment' => 'ID в 1с'])]
    private ?string $external1cId = null;

    /**
     * Адрес страницы (alias)
     */
    #[ORM\Column(type: 'string', unique: true, options: ['comment' => 'Alias страницы'])]
    private string $alias;

    /**
     * Название товара
     */
    #[ORM\Column(type: 'string', options: ['comment' => 'Наименование'])]
    private string $name;

    /**
     * Артикул
     *
     * @var string|null
     */
    #[ORM\Column(name: 'sku', type: 'string', nullable: true)]
    protected ?string $sku = null;


    /**
     * Цена
     */
    #[ORM\Column(type: 'integer', options: ['comment' => 'Цена'])]
    #[Assert\Positive]
    private int $price;

    /**
     * Цена со скидкой (при наличии скидки)
     */
    #[ORM\Column(type: 'integer', nullable: true, options: ['comment' => 'Цена со скидкой'])]
    private ?int $discountedPrice = null;

    /**
     * Старая цена
     */
    #[ORM\Column(type: 'integer', options: ['comment' => 'Старая цена'])]
    private int $oldPrice;


    /**
     * Флаг: Активен
     * Если товар не активен, никакие действия с ним производить нельзя
     */
    #[ORM\Column(type: 'boolean', options: ['comment' => 'Активен'])]
    private bool $isActive;

    /**
     * Флаг: Удален
     */
    #[ORM\Column(type: 'boolean', options: ['comment' => 'Удален'])]
    private bool $isDeleted = false;

    /**
     * Флаг: Доступен для покупки
     * Это означает, что товар будет отображаться в каталоге и его можно купить
     */
    #[ORM\Column(type: 'boolean', options: ['comment' => 'Доступен для покупки'])]
    private bool $availableForPurchase;

    /**
     * Скидка в %
     */
    #[ORM\Column(type: 'integer', nullable: true, options: ['comment' => 'Скидка в %'])]
    private ?int $discount_percent = null;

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
     * Описание товара
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Description страницы'])]
    private ?string $description = null;

    /**
     * Состав
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Состав'])]
    private ?string $composition = null;

    /**
     * Эффект
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Эффект'])]
    private ?string $effect = null;

    /**
     * Метод применения
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Метод применения'])]
    private ?string $methodOfApplying = null;

    /**
     * Результат использования
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Результат'])]
    private ?string $result = null;

    /**
     * Текстура товара
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Текстура товара'])]
    private ?string $texture = null;


    /**
     * Остаток товара на складах
     */
    #[ORM\Column(type: 'integer', options: ['comment' => 'Остаток, шт'])]
    private int $availableInStock = 0;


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
     * Категория
     */
    #[ORM\ManyToOne(targetEntity: Category::class)]
    private Category $category;

    /**
     * Бренд
     */
    #[ORM\ManyToOne(targetEntity: Brand::class, inversedBy: 'products')]
    private Brand $brand;

    /**
     * Изображения товара
     */
    #[ORM\OneToMany(mappedBy: 'Product', targetEntity: ProductImage::class, cascade: ['persist', 'remove'], fetch: 'EXTRA_LAZY')]
    private Collection $ProductImages;

    #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'Products', fetch: 'EXTRA_LAZY')]
    private Collection $Tags;

    /**
     * Свойства товара
     */
    #[ORM\ManyToMany(targetEntity: ProductProperty::class, mappedBy: 'Products')]
    private Collection $productProperties;

    /**
     * Значения свойств товара
     */
    #[ORM\OneToMany(mappedBy: 'Product', targetEntity: ProductPropertyValue::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $productPropertyValues;

    /**
     * Акции "Подарок при заказе" в которых участвует товар
     */
    #[ORM\ManyToMany(targetEntity: GiftInOrder::class, mappedBy: 'gifts')]
    private Collection $giftPromotions;


    #[Pure] public function __construct()
    {
        $this->ProductImages         = new ArrayCollection();
        $this->Tags                  = new ArrayCollection();
        $this->productProperties     = new ArrayCollection();
        $this->productPropertyValues = new ArrayCollection();
        $this->giftPromotions        = new ArrayCollection();
    }

    /**
     * Вернуть идентификатор
     */
    public function getId(): ?int
    {
        return $this->id;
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
     * Вернуть скидку (в %)
     */
    public function getDiscountPercent(): ?int
    {
        return $this->discount_percent;
    }

    /**
     * Установить скидку (в %)
     */
    public function setDiscountPercent(?int $discountPercent): void
    {
        $this->discount_percent = $discountPercent;
    }

    /**
     * Вернуть флаг: Активен
     */
    public function isActive(): bool
    {
        return $this->isActive;
    }

    /**
     * Установить флаг: Активен
     */
    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }


    /**
     * Вернуть цену
     */
    public function getPrice(): int
    {
        return $this->price;
    }

    /**
     * Установить цену
     */
    public function setPrice(int $price): void
    {
        $this->price = $price;
    }

    /**
     * Вернуть наименование товара
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Установить наименование товара
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * Вернуть алиас
     */
    public function getAlias(): string
    {
        return $this->alias;
    }

    /**
     * Установить алиас
     */
    public function setAlias(string $alias): void
    {
        $this->alias = $alias;
    }

    /**
     * Установить Id
     *
     *
     */
    public function setId(int $id): Product
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Вернуть категорию
     */
    public function getCategory(): Category
    {
        return $this->category;
    }

    /**
     * Установить категорию
     */
    public function setCategory(Category $category): void
    {
        $this->category = $category;
    }

    /**
     * Вернуть бренд
     */
    public function getBrand(): Brand
    {
        return $this->brand;
    }

    /**
     * Установить бренд
     */
    public function setBrand(Brand $brand): void
    {
        $this->brand = $brand;
    }

    /**
     * Вернуть артикул
     */
    public function getSku(): ?string
    {
        return $this->sku;
    }

    /**
     * Установить артикул
     */
    public function setSku(?string $sku): void
    {
        $this->sku = $sku;
    }

    /**
     * Вернуть изображения товара
     *
     * @return ProductImage[]
     */
    public function getProductImages(): Collection
    {
        return $this->ProductImages;
    }

    /**
     * Добавить изображение товара
     *
     *
     * @return $this
     */
    public function addProductImage(ProductImage $productImage): self
    {
        if (!$this->ProductImages->contains($productImage)) {
            $this->ProductImages[] = $productImage;
            $productImage->setProduct($this);
        }

        return $this;
    }

    /**
     * Удалить изображение товара
     *
     *
     * @return $this
     */
    public function removeProductImage(ProductImage $productImage): self
    {
        if ($this->ProductImages->removeElement($productImage)) {
            // set the owning side to null (unless already changed)
            if ($productImage->getProduct() === $this) {
                $productImage->setProduct(null);
            }
        }

        return $this;
    }

    /**
     * Вернуть Meta Title
     */
    public function getMetaTitle(): ?string
    {
        return $this->meta_title;
    }

    /**
     * Установить Meta Title
     *
     *
     * @return $this
     */
    public function setMetaTitle(?string $meta_title): self
    {
        $this->meta_title = $meta_title;

        return $this;
    }

    /**
     * Вернуть Meta Description
     */
    public function getMetaDescription(): ?string
    {
        return $this->meta_description;
    }

    /**
     * Установить Meta Description
     *
     *
     * @return $this
     */
    public function setMetaDescription(?string $meta_description): self
    {
        $this->meta_description = $meta_description;

        return $this;
    }

    /**
     * Вернуть описание товара
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Установить описание товара
     */
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    /**
     * Вернуть состав
     */
    public function getComposition(): ?string
    {
        return $this->composition;
    }

    /**
     * Установить состав
     */
    public function setComposition(?string $composition): void
    {
        $this->composition = $composition;
    }

    /**
     * Вернуть Эффект
     */
    public function getEffect(): ?string
    {
        return $this->effect;
    }

    /**
     * Установить эффект
     */
    public function setEffect(?string $effect): void
    {
        $this->effect = $effect;
    }

    /**
     * Вернуть способы применения
     */
    public function getMethodOfApplying(): ?string
    {
        return $this->methodOfApplying;
    }

    /**
     * Установить способы применения
     */
    public function setMethodOfApplying(?string $methodOfApplying): void
    {
        $this->methodOfApplying = $methodOfApplying;
    }

    /**
     * Вернуть результат действия товара
     */
    public function getResult(): ?string
    {
        return $this->result;
    }

    /**
     * Установить результат действия товара
     */
    public function setResult(?string $result): void
    {
        $this->result = $result;
    }

    /**
     * Вернуть текстуру
     */
    public function getTexture(): ?string
    {
        return $this->texture;
    }

    /**
     * Установить текстуру
     */
    public function setTexture(?string $texture): void
    {
        $this->texture = $texture;
    }

    /**
     * Вернуть теги товара
     *
     * @return Collection|Tag[]
     */
    public function getTags(): Collection
    {

        return $this->Tags;
    }

    /**
     * Добавить тег
     *
     *
     * @return $this
     */
    public function addTag(Tag $tag): self
    {
        if (!$this->Tags->contains($tag)) {
            $this->Tags[] = $tag;
        }

        return $this;
    }

    /**
     * Удалить Тег
     *
     *
     * @return $this
     */
    public function removeTag(Tag $tag): self
    {
        $this->Tags->removeElement($tag);

        return $this;
    }

    /**
     * Вернуть свойства товара
     *
     * @return Collection|ProductProperty[]
     */
    public function getProductProperties(): Collection
    {
        return $this->productProperties;
    }

    /**
     * Добавить свойство товара
     *
     *
     * @return $this
     */
    public function addProductProperty(ProductProperty $productProperty): self
    {
        if (!$this->productProperties->contains($productProperty)) {
            $this->productProperties[] = $productProperty;
            $productProperty->addProduct($this);
        }

        return $this;
    }

    /**
     * Удалить свойство товара
     *
     *
     * @return $this
     */
    public function removeProductProperty(ProductProperty $productProperty): self
    {
        if ($this->productProperties->removeElement($productProperty)) {
            $productProperty->removeProduct($this);
        }

        return $this;
    }

    /**
     * Вернуть значение свойства тоара
     *
     * @return Collection|ProductPropertyValue[]
     */
    public function getProductPropertyValues(): Collection
    {
        return $this->productPropertyValues;
    }

    /**
     * Добавить значение свойства товара
     *
     *
     * @return $this
     */
    public function addProductPropertyValue(ProductPropertyValue $productPropertyValue): self
    {
        if (!$this->productPropertyValues->contains($productPropertyValue)) {
            $this->productPropertyValues[] = $productPropertyValue;
            $productPropertyValue->setProduct($this);
        }

        return $this;
    }

    /**
     * Удалить значение свойства товара
     *
     *
     * @return $this
     */
    public function removeProductPropertyValue(ProductPropertyValue $productPropertyValue): self
    {
        if ($this->productPropertyValues->removeElement($productPropertyValue)) {
            // set the owning side to null (unless already changed)
            if ($productPropertyValue->getProduct() === $this) {
                $productPropertyValue->setProduct(null);
            }
        }

        return $this;
    }

    /**
     * Вернуть значение конкретного свойства товара
     *
     *
     * @return mixed
     */
    public function getProductPropertyValueByProductProperty(ProductProperty $productProperty)
    {
        $criteria = Criteria::create()
                            ->where(Criteria::expr()->eq('ProductProperty', $productProperty))
                            ->setFirstResult(0)
                            ->setMaxResults(1);

        return $this->getProductPropertyValues()->matching($criteria)->first();
    }

    /**
     * TODO: Проверить! Протестировать! Поправить!
     */
    public function jsonSerialize(): array
    {
        return [
            'id'          => $this->getId(),
            'name'        => $this->getName(),
            'images'      => $this->getProductImages(),
            'price'       => $this->getPrice(),
            'discountedPrice'    => $this->getDiscountedPrice(),
            'description' => $this->getDescription(),
            'mileage'     => $this->getCategory(),
            'sku'         => $this->getSku(),
            'brand' => [
                'name' => $this->getBrand()->getName(),
                'id'   => $this->getBrand()->getId(),
            ],
            'category' => [
                'id'   => $this->getCategory()->getId(),
                'name' => $this->getCategory()->getName(),
            ],
        ];
    }

    /**
     * Вернуть флаг: Доступен для покупки
     */
    public function isAvailableForPurchase(): bool
    {
        if ($this->isActive) {
            return $this->getPrice() > 0 ? $this->availableForPurchase : false;
        }

        return false;
    }

    /**
     * Установить флаг: Доступен для покупки
     */
    public function setAvailableForPurchase(bool $availableForPurchase): void
    {
        $this->availableForPurchase = $availableForPurchase;
    }

    /**
     * @return Collection<int, GiftInOrder>
     */
    public function getGiftPromotions(): Collection
    {
        return $this->giftPromotions;
    }

    public function addGiftPromotion(GiftInOrder $giftPromotion): self
    {
        if (!$this->giftPromotions->contains($giftPromotion)) {
            $this->giftPromotions[] = $giftPromotion;
            $giftPromotion->addGift($this);
        }

        return $this;
    }

    public function removeGiftPromotion(GiftInOrder $giftPromotion): self
    {
        if ($this->giftPromotions->removeElement($giftPromotion)) {
            $giftPromotion->removeGift($this);
        }

        return $this;
    }

    /**
     * Вернуть кол-во товара на складах
     */
    public function getAvailableInStock(): int
    {
        return $this->availableInStock;
    }

    /**
     * Установить кол-во товара на складах
     */
    public function setAvailableInStock(int $availableInStock): void
    {
        $this->availableInStock = $availableInStock;
    }

    /**
     * Вернуть ID в 1с
     */
    public function getExternal1cId(): ?string
    {
        return $this->external1cId;
    }

    /**
     * Установить ID в 1с
     */
    public function setExternal1cId(?string $external1cId): void
    {
        $this->external1cId = $external1cId;
    }

    /**
     * Вернуть флаг: Товар удален
     */
    public function isDeleted(): bool
    {
        return $this->isDeleted;
    }

    /**
     * Установить флаг: Товар удален
     */
    public function setIsDeleted(bool $isDeleted): void
    {
        $this->isDeleted = $isDeleted;
    }

    /**
     * Вернуть цену со скидкой
     *
     * @return int|null
     */
    public function getDiscountedPrice(): ?int
    {
        return $this->discountedPrice;
    }

    /**
     * Установить цену со скидкой
     *
     * @param int|null $discountedPrice
     */
    public function setDiscountedPrice(?int $discountedPrice): void
    {
        $this->discountedPrice = $discountedPrice;
    }


    /**
     * Вернуть текущую цену на товар
     * Если цена со скидкой установлена, то вернет цену со скидкой, в противном случае вернется исходная цена
     *
     * @return int
     */
    public function getCurrentPrice(): int
    {
        return $this->getDiscountedPrice() ?? $this->getPrice();
    }

    /**
     * Вернуть старую цену
     */
    public function getOldPrice(): int
    {
        return $this->oldPrice;
    }

    /**
     * Установить старую цену
     */
    public function setOldPrice(int $oldPrice): void
    {
        $this->oldPrice = $oldPrice;
    }
}
