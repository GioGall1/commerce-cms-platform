<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\CartRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use JetBrains\PhpStorm\Pure;

/**
 * Корзина
 */
#[ORM\Entity(repositoryClass: CartRepository::class)]
class Cart
{
    /** @var int Статус: корзина не оформлена */
    final public const STATUS_NOT_COMPLETED = 1;
    /** @var int Корзина оформлена (создан Заказ) */
    final public const STATUS_IN_ORDER = 2;

    /** @var string[] Доступные статусы корзины */
    final public const STATUSES = [
        self::STATUS_NOT_COMPLETED => 'not_completed',
        self::STATUS_IN_ORDER => 'in_order',
    ];

    /**
     * Идентификатор корзины (не используем)
     * @see $cart_id
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private readonly int $id;

    /**
     * Основной идентификатор корзины покупатель
     */
    #[ORM\Column(type: 'string', length: 255)]
    private string $cart_id;

    /**
     * Покупатель
     */
    #[ORM\OneToOne(targetEntity: User::class, inversedBy: 'cart', cascade: ['persist', 'remove'])]
    private ?User $User = null;

    /**
     * Товары в корзине
     */
    #[ORM\OneToMany(targetEntity: CartItem::class, mappedBy: 'cart', orphanRemoval: true, cascade: ['persist', 'remove'])]
    private Collection $CartItem;


    /**
     * Статус корзины
     *
     * @see STATUSES
     */
    #[ORM\Column(type: 'integer', length: 255, options: ['default' => 1, 'comment' => 'Статус корзины'])]
    private int $status = self::STATUS_NOT_COMPLETED;

    #[ORM\ManyToOne(targetEntity: Coupon::class, inversedBy: 'carts')]
    private ?Coupon $coupon = null;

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


    #[Pure] public function __construct()
    {
        $this->CartItem = new ArrayCollection();
    }


    /**
     * Вернуть Id
     */
    public function getId(): ?int
    {
        return $this->id;
    }


    /**
     * Вернуть идентификатор корзины покупателя
     */
    public function getCartId(): ?string
    {
        return $this->cart_id;
    }


    /**
     * Установить идентификатор корзины покупателя
     *
     *
     * @return $this
     */
    public function setCartId(string $cart_id): self
    {
        $this->cart_id = $cart_id;

        return $this;
    }


    /**
     * Вернуть покупателя
     */
    public function getUser(): ?User
    {
        return $this->User;
    }


    /**
     * Установить покупателя
     *
     *
     * @return $this
     */
    public function setUser(?User $User): self
    {
        $this->User = $User;

        return $this;
    }


    /**
     * Вернуть список товаров в корзине
     *
     * @return Collection<int, CartItem>
     */
    public function getCartItem(): Collection
    {
        return $this->CartItem;
    }


    /**
     * Добавить товар в корзину
     * Если товар уже есть в корзине, увеличить кол-во товара
     *
     *
     * @return $this
     */
    public function addCartItem(CartItem $cartItem): self
    {
        if (!$this->CartItem->contains($cartItem)) {
            $this->CartItem[] = $cartItem;
            $cartItem->setCart($this);
        } else {
            /** @var CartItem $currentCartItem */
            $currentCartItem = $this->getCartItemByProduct($cartItem->getProduct());
            $currentCartItem->setQuantity($currentCartItem->getQuantity() + 1);
        }

        return $this;
    }


    /**
     * Удалить товар из корзины
     *
     *
     * @return $this
     */
    public function removeCartItem(?CartItem $cartItem): self
    {
        if ($this->CartItem->removeElement($cartItem)) {
            // set the owning side to null (unless already changed)
//            if ($cartItem->getCart() === $this) {
//                $cartItem->setCart(null);
//            }
        }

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
     * Вернуть статус корзины
     */
    public function getStatus(): int
    {
        return $this->status;
    }


    /**
     * Установить статус корзины
     */
    public function setStatus(int $status): void
    {
        $this->status = $status;
    }


    /**
     * Найти позицию в корзине по Product
     *
     *
     */
    public function getCartItemByProduct(Product $product): mixed
    {
        $criteria = Criteria::create()
                            ->where(Criteria::expr()->eq('Product', $product))
                            ->setFirstResult(0)
                            ->setMaxResults(1);

        return $this->getCartItem()->matching($criteria)->first();
    }


    /**
     * Вернуть кол-во товаров в корзине
     */
    #[Pure] public function getCountProductInCart(): int
    {
        $qty = 0;

        /** @var CartItem $cartItem */
        foreach ($this->getCartItem() as $cartItem) {
            $qty = $qty + $cartItem->getQuantity();
        }

        return $qty;
    }

    /**
     * Вернуть купон на скидку
     */
    public function getCoupon(): ?Coupon
    {
        return $this->coupon;
    }

    /**
     * Установить купон на скидку
     */
    public function setCoupon(?Coupon $coupon): void
    {
        $this->coupon = $coupon;
    }
}
