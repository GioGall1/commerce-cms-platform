<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\CouponRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Entity;
use Gedmo\Mapping\Annotation as Gedmo;
use JetBrains\PhpStorm\Pure;


/**
 * Купон на скидку
 */
#[Entity(repositoryClass: CouponRepository::class)]

class Coupon
{
    /** @var int Тип скидки: Процент % от стоимости */
    final public const DISCOUNT_TYPE_PERCENT  = 0;
    /** @var int Тип скидки: Фиксированная сумма скидки */
    final public const DISCOUNT_TYPE_CURRENCY = 1;

    /** @var string[] Список типов скидок */
    final public const DISCOUNT_TYPES = [
        self::DISCOUNT_TYPE_PERCENT  => 'discount amount in percent',
        self::DISCOUNT_TYPE_CURRENCY => 'discount amount in currency',
    ];

    final public const DISCOUNT_TYPE_SYMBOLS = [
        self::DISCOUNT_TYPE_PERCENT  => '%',
        self::DISCOUNT_TYPE_CURRENCY => '₽',
        ];

    /**
     * ID Купона
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['comment' => 'ID купона'])]
    private readonly int $id;

    /**
     * Код купона
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'Код'])]
    private string $code;

    /**
     * Размер скидки
     */
    #[ORM\Column(type: 'integer', options: ['comment' => 'Размер скидки'])]
    private int $discountAmount;

    /**
     * Тип скидки
     * фиксированная сумма в рублях или процент
     *
     * @see DISCOUNT_TYPES
     */
    #[ORM\Column(type: 'integer', options: ['comment' => 'Тип скидки'])]
    private int $discountType;

    /**
     * Срок начала действия купона
     */
    #[ORM\Column(type: 'datetime_immutable', nullable: true, options: ['comment' => 'Срок действия купона'])]
    private ?DateTimeImmutable $startDatetime = null;

    /**
     * Срок окончания действия купона
     */
    #[ORM\Column(type: 'datetime_immutable', nullable: true, options: ['comment' => 'Срок действия купона'])]
    private ?DateTimeImmutable $endDatetime = null;

    /**
     * Корзины в которых использовался купон
     *
     * @var Collection
     */
    #[ORM\OneToMany(mappedBy: 'coupon', targetEntity: Cart::class)]
    private Collection $carts;

    /**
     * Заказы в которых использовался купон
     *
     * @var Collection
     */
    #[ORM\OneToMany(mappedBy: 'coupon', targetEntity: Order::class)]
    private Collection $orders;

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
     * Флаг: Активен
     */
    #[ORM\Column(type: 'boolean')]
    private bool $isActive;


    #[Pure] public function __construct()
    {
        $this->carts = new ArrayCollection();
        $this->orders = new ArrayCollection();
    }

    /**
     * Вернуть флаг: Активен
     */
    public function getIsActive(): ?bool
    {
        return $this->isActive;
    }


    /**
     * Установить флаг: Активен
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
     * Вернуть ID
     */
    public function getId(): ?int
    {
        return $this->id;
    }


    /**
     * Вернуть код купона
     */
    public function getCode(): ?string
    {
        return $this->code;
    }


    /**
     * Установить код купона
     *
     *
     * @return $this
     */
    public function setCode(string $code): self
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Вернуть размер скидки
     */
    public function getDiscountAmount(): ?int
    {
        return $this->discountAmount;
    }

    /**
     * Установить размер скидки
     *
     *
     * @return $this
     */
    public function setDiscountAmount(int $discountAmount): self
    {
        $this->discountAmount = $discountAmount;

        return $this;
    }


    /**
     * Вернуть тип купона
     * @see DISCOUNT_TYPES
     */
    public function getDiscountType(): int
    {
        return $this->discountType;
    }

    /**
     * Установить тип скидки
     */
    public function setDiscountType(int $discountType): void
    {
        $this->discountType = $discountType;
    }


    /**
     * Вернуть знак скидки %|₽
     */
    public function getDiscountSign(): string
    {
        return match ($this->getDiscountType()) {
            Coupon::DISCOUNT_TYPE_PERCENT  => '%',
            Coupon::DISCOUNT_TYPE_CURRENCY => '₽',
        };
    }


    /**
     * Вернуть дату начала действия купона
     */
    public function getStartDateTime(): ?DateTimeImmutable
    {
        return $this->startDatetime;
    }

    /**
     * Установить дату начала действия купона
     *
     *
     * @return $this
     */
    public function setStartDateTime(?DateTimeImmutable $startDatetime): self
    {
        $this->startDatetime = $startDatetime;

        return $this;
    }

    /**
     * Вернуть дату окончания действия купона
     */
    public function getEndDateTime(): ?DateTimeImmutable
    {
        return $this->endDatetime;
    }


    /**
     * Установить дату окончания действия купона
     *
     *
     * @return $this
     */
    public function setEndDateTime(?DateTimeImmutable $endDatetime): self
    {
        $this->endDatetime = $endDatetime;

        return $this;
    }


    /**
     * Вернуть дату создания
     */
    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }


    /**
     * Установить дату создания
     *
     *
     * @return $this
     */
    public function setCreatedAt(?DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }


    /**
     * Вернуть дату обновления
     */
    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }


    /**
     * Установить дату обновления
     *
     *
     * @return $this
     */
    public function setUpdatedAt(?DateTimeImmutable $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    /**
     * @return Collection<int, Cart>
     */
    public function getCarts(): Collection
    {
        return $this->carts;
    }

    public function addCart(Cart $cart): self
    {
        if (!$this->carts->contains($cart)) {
            $this->carts[] = $cart;
            $cart->setCoupon($this);
        }

        return $this;
    }

    public function removeCart(Cart $cart): self
    {
        if ($this->carts->removeElement($cart)) {
            // set the owning side to null (unless already changed)
            if ($cart->getCoupon() === $this) {
                $cart->setCoupon(null);
            }
        }

        return $this;
    }


    /**
     * @return Collection<int, Order>
     */
    public function getOrders(): Collection
    {
        return $this->orders;
    }

    public function addOrder(Order $order): self
    {
        if (!$this->orders->contains($order)) {
            $this->orders[] = $order;
            $order->setCoupon($this);
        }

        return $this;
    }

    public function removeOrder(Order $order): self
    {
        if ($this->carts->removeElement($order)) {
            // set the owning side to null (unless already changed)
            if ($order->getCoupon() === $this) {
                $order->setCoupon(null);
            }
        }

        return $this;
    }

    /**
     * Вернуть срок действия купана строкой
     *
     * @return string
     */
    public function getTimeOfActionString(): string
    {
        $str = '';
        if ($this->getStartDateTime() !== null) {
            $str .= 'с ' . $this->getStartDateTime()->format('Y-m-d');
        }

        if ($this->getEndDateTime() !== null) {
            $str .= ' до '. $this->getEndDateTime()->format('Y-m-d');
        }

        return $str;
    }

    /**
     * Вернуть размер скидки
     * @return string
     */
    public function getDiscountAmountFormatted(): string
    {
        return $this->getDiscountAmount() .  self::DISCOUNT_TYPE_SYMBOLS[$this->getDiscountType()];
    }
}
