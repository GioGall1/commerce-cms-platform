<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\OrderItemRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * Товары в заказе
 */
#[ORM\Entity(repositoryClass: OrderItemRepository::class)]
class OrderItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    /**
     * Товар
     */
    #[ORM\ManyToOne(targetEntity: Product::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Product $Product;

    /**
     * Название товара на момент заказа
     */
    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    /**
     * Исходная стоимость товара
     */
    #[ORM\Column(type: 'integer')]
    private int $price;


    /**
     * Цена со скидкой (при наличии скидки)
     */
    #[ORM\Column(type: 'integer', nullable: true, options: ['comment' => 'Цена со скидкой'])]
    private ?int $discountedPrice = null;

    /**
     * Цена по которой купили товар
     */
    #[ORM\Column(type: 'integer', nullable: true, options: ['comment' => 'Цена со скидкой'])]
    private int $purchasePrice;


    /**
     * Кол-во заказанного товара
     */
    #[ORM\Column(type: 'integer')]
    private int $quantity = 1;

    /**
     * Заказ
     */
    #[ORM\ManyToOne(targetEntity: Order::class, inversedBy: 'OrderItems')]
    #[ORM\JoinColumn(nullable: false)]
    private Order $CustomerOrder;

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
    private DateTimeImmutable $updatedAt;


    /**
     * Вернуть идентификатор
     */
    public function getId(): ?int
    {
        return $this->id;
    }


    /**
     * Вернуть товар
     */
    public function getProduct(): ?Product
    {
        return $this->Product;
    }


    /**
     * Установить товар
     *
     *
     * @return $this
     */
    public function setProduct(?Product $Product): self
    {
        $this->Product = $Product;

        return $this;
    }


    /**
     * Вернуть название товара на момент оформления заказа
     */
    public function getName(): ?string
    {
        return $this->name;
    }


    /**
     * Установить название товара на момент оформления заказа
     *
     *
     * @return $this
     */
    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }


    /**
     * Установить стоимость товара на момент оформления заказа
     */
    public function getPrice(): ?int
    {
        return $this->price;
    }


    /**
     * Установить цену на момент оформления заказа
     *
     *
     * @return $this
     */
    public function setPrice(int $price): self
    {
        $this->price = $price;

        return $this;
    }


    /**
     * Вернуть кол-во товаров в заказе
     */
    public function getQuantity(): ?int
    {
        return $this->quantity;
    }


    /**
     * Установить кол-во товаров в заказе
     *
     *
     * @return $this
     */
    public function setQuantity(int $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }


    /**
     * Вернуть Заказ
     */
    public function getCustomerOrder(): ?Order
    {
        return $this->CustomerOrder;
    }


    /**
     * Установить заказ
     *
     *
     * @return $this
     */
    public function setCustomerOrder(?Order $CustomerOrder): self
    {
        $this->CustomerOrder = $CustomerOrder;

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
        return $this->updatedAt;
    }


    /**
     * Установить дату обновления
     *
     *
     * @return $this
     */
    public function setUpdatedAt(DateTimeImmutable $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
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
     * Вернуть стоимость за которую куплен товар
     *
     * @return int|null
     */
    public function getPurchasePrice(): ?int
    {
        return $this->purchasePrice ?? null;
    }

    /**
     * Установить стоимость за которую куплен товар
     *
     * @param int $purchasePrice
     */
    public function setPurchasePrice(int $purchasePrice): void
    {
        $this->purchasePrice = $purchasePrice;
    }


}
