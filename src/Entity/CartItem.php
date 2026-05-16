<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\CartItemRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * Товар в корзине
 */
#[ORM\Entity(repositoryClass: CartItemRepository::class)]
class CartItem
{
    /**
     * ID
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    /**
     * Корзина
     */
    #[ORM\ManyToOne(targetEntity: Cart::class, inversedBy: 'CartItem')]
    #[ORM\JoinColumn(nullable: true)]
    private Cart $cart;

    /**
     * Товар
     */
    #[ORM\ManyToOne(targetEntity: Product::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Product $Product;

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
     * Кол-во товара в корзине
     */
    #[ORM\Column(type: 'integer', options: ['default' => 1, 'comment' => 'Кол-во товара'])]
    private int $quantity = 1;

    /**
     * Флаг: Это подарок
     */
    #[ORM\Column(type: 'boolean', options: ['default' => 0, 'comment' => 'Флаг: Это подарок'])]
    private bool $isGift = false;

    /**
     * Вернуть идентификатор
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Вернуть корзину
     */
    public function getCart(): ?Cart
    {
        return $this->cart;
    }

    /**
     * Установить корзину
     *
     *
     * @return $this
     */
    public function setCart(?Cart $cart): self
    {
        $this->cart = $cart;

        return $this;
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
     * Вернуть кол-во
     */
    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    /**
     * Установить кол-во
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
     * Вернуть флаг: Это подарок
     */
    public function isGift(): bool
    {
        return $this->isGift;
    }

    /**
     * Установить флаг: Это подарок
     */
    public function setIsGift(bool $isGift): void
    {
        $this->isGift = $isGift;
    }


}
