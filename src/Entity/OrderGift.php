<?php

namespace App\Entity;

use App\Repository\OrderItemRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * Подарки в заказе
 */
#[ORM\Entity(repositoryClass: OrderItemRepository::class)]
class OrderGift
{
    /**
     * Идентификатор
     */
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
     * Кол-во заказанного товара
     */
    #[ORM\Column(type: 'integer')]
    private int $quantity = 1;

    /**
     * Заказ
     */
    #[ORM\ManyToOne(targetEntity: Order::class, inversedBy: 'gifts')]
    #[ORM\JoinColumn(nullable: false)]
    private Order $order;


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
     * Вернуть кол-во товара
     */
    public function getQuantity(): ?int
    {
        return $this->quantity;
    }


    /**
     * Установить кол-во товара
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
    public function getOrder(): ?Order
    {
        return $this->order;
    }


    /**
     * Установить заказ
     *
     *
     * @return $this
     */
    public function setOrder(?Order $CustomerOrder): self
    {
        $this->order = $CustomerOrder;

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


}
