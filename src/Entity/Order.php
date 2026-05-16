<?php
declare(strict_types=1);
namespace App\Entity;

use App\Repository\OrderRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinTable;
use Doctrine\ORM\Mapping\ManyToMany;
use Gedmo\Mapping\Annotation as Gedmo;
use JetBrains\PhpStorm\Pure;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`order`')]
class Order
{
    /** @var string Префикс для номера заказа */
    final public const PREFIX = 'M-';

    /** @var int Статус заказа: Новый */
    final public const STATUS_NEW         = 1;
    /** @var int Статус заказа: В процессе */
    final public const STATUS_IN_PROGRESS = 2;
    /** @var int Статус заказа: Выполнен */
    final public const STATUS_DONE        = 3;
    /** @var int Статус заказа: Отменён */
    final public const STATUS_CANCEL      = 4;
    /** @var int Статус заказа: Удален */
    final public const STATUS_REMOVED     = 5;

    /** @var string[] Доступные статусы заказа */
    final public const STATUSES = [
        self::STATUS_NEW         => 'new',
        self::STATUS_IN_PROGRESS => 'inProcess',
        self::STATUS_DONE        => 'done',
        self::STATUS_CANCEL      => 'cancel',
        self::STATUS_REMOVED     => 'removed',
    ];

    /** @var string[] Доступные статусы заказа */
    final public const STATUSES_RU = [
        self::STATUS_NEW         => 'новый',
        self::STATUS_IN_PROGRESS => 'в процессе',
        self::STATUS_DONE        => 'выполнен',
        self::STATUS_CANCEL      => 'отменён',
        self::STATUS_REMOVED     => 'удален',
    ];

    /**
     * Список доступных статусов заказа
     * @var int[]
     */
    final public const STATUSES_LIST = [
        self::STATUS_NEW,
        self::STATUS_IN_PROGRESS,
        self::STATUS_DONE,
        self::STATUS_CANCEL,
        self::STATUS_REMOVED,
    ];


    /**
     * Идентификатор заказа
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    /**
     * Идентификатор заказа в 1с
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'ID в 1с'])]
    private ?string $external_1c_id = null;

    /**
     * Покупатель
     */
    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'Orders')]
    private ?User $User = null;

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
     * Дата удаления
     */
    #[ORM\Column(type: 'datetime_immutable', nullable: true,  options: ['comment' => 'Дата удаления'])]
    private ?DateTimeImmutable $removedAt = null;


    /**
     * ФИО покупателя
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'ФИО'])]
    private string $fio;

    /**
     * Комментарий
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'Комментарий'])]
    private ?string $comment = '';

    /**
     * Адрес доставки
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'Адрес доставки'])]
    private string $adress;


    /**
     * Email покупателя
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'Email'])]
    private string $email;


    /**
     * Телефон покупателя
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'Телефон'])]
    private string $phone;

    /**
     * Способ доставки
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'Доставка'])]
    private string $deliveryType = "СДЭК";

    /**
     * Способ оплаты
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'Способ оплаты'])]
    private string $paymentType = 'Наличные';

    /**
     * Код пункта самовывоза
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'Код пункта самовывоза'])]
    private ?string $chosenPost = null;

    /**
     * Стоимость доставки
     *
     * @see STATUSES
     */
    #[ORM\Column(type: 'integer', options: ['comment' => 'Стоимость доставки'])]
    private int $shippingCost = 0;

    /**
     * Статус заказа
     *
     * @see STATUSES
     */
    #[ORM\Column(type: 'integer', options: ['comment' => 'Статус заказа'])]
    private int $status = self::STATUS_NEW;

    #[ORM\ManyToOne(targetEntity: Coupon::class, inversedBy: 'orders')]
    private ?Coupon $coupon = null;

    /**
     * Тип скидки
     * фиксированная сумма в рублях или процент
     *
     * @see Coupon::DISCOUNT_TYPES
     */
    #[ORM\Column(type: 'integer', nullable: true, options: ['comment' => 'Тип скидки'])]
    private ?int $discountType = null;

    /**
     * Размер скидки
     */
    #[ORM\Column(type: 'integer', nullable: true, options: ['comment' => 'Размер скидки'])]
    private ?int $discountAmount = null;

    /**
     * Итоговая сумма товаров
     */
    #[ORM\Column(type: 'integer', options: ['comment' => 'Итоговая сумма заказа'])]
    private int $totalPrice;

    /**
     * Заказанные товары
     */
    #[ORM\OneToMany(mappedBy: 'CustomerOrder', targetEntity: OrderItem::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $OrderItems;

    /**
     * Заказанные товары
     */
    #[ORM\OneToMany(mappedBy: 'order', targetEntity: OrderGift::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $gifts;

    #[Pure] public function __construct()
    {
        $this->OrderItems = new ArrayCollection();
        $this->gifts      = new ArrayCollection();
    }


    /**
     * Вернуть ID заказа
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Вернуть ID заказа с префиксом
     */
    public function getIdWithPrefix(): string
    {
        return self::PREFIX.$this->id;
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
     * Вернуть комментарий к заказу
     */
    public function getComment(): ?string
    {
        return $this->comment;
    }


    /**
     * Установить комментарий к заказу
     */
    public function setComment(?string $comment): void
    {
        $this->comment = $comment;
    }


    /**
     * Вернуть ФИО покупателя
     */
    public function getFio(): string
    {
        return $this->fio;
    }


    /**
     * Установить ФИО покупателя
     */
    public function setFio(string $fio): void
    {
        $this->fio = $fio;
    }


    /**
     * Вернуть адрес доставки
     */
    public function getAdress(): string
    {
        return $this->adress;
    }


    /**
     * Установить адрес доставки
     */
    public function setAdress(string $adress): void
    {
        $this->adress = $adress;
    }


    /**
     * Вернуть Email покупателя
     */
    public function getEmail(): string
    {
        return $this->email;
    }


    /**
     * Установить Email покупателя
     */
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }


    /**
     * Вернуть телефон покупателя
     */
    public function getPhone(): string
    {
        return $this->phone;
    }


    /**
     * Установить телефон покупателя
     */
    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }


    /**
     * Вернуть способ доставки
     */
    public function getDeliveryType(): string
    {
        return $this->deliveryType;
    }


    /**
     * Установить способ доставки
     */
    public function setDeliveryType(string $deliveryType): void
    {
        $this->deliveryType = $deliveryType;
    }


    /**
     * Вернуть способ оплаты
     */
    public function getPaymentType(): string
    {
        return $this->paymentType;
    }


    /**
     * Установить способ оплаты
     */
    public function setPaymentType(string $paymentType): void
    {
        $this->paymentType = $paymentType;
    }


    /**
     * Вернуть статус заказа
     */
    public function getStatus(): int
    {
        return $this->status;
    }

    /**
     * Вернуть статус заказа в виде текста на русском
     */
    public function getStatusRu(): string
    {
        return self::STATUSES_RU[$this->status];
    }


    /**
     * Установить статус заказа
     */
    public function setStatus(int $status): void
    {
        $this->status = $status;
    }


    /**
     * Вернуть сумму заказа (ИТОГО)
     */
    public function getTotalPrice(): int
    {
        return $this->totalPrice;
    }


    /**
     * Установить сумму заказа (ИТОГО)
     */
    public function setTotalPrice(int $totalPrice): void
    {
        $this->totalPrice = $totalPrice;
    }


    /**
     * Вернуть подарки в заказе
     *
     * @return Collection|OrderGift[]
     */
    public function getGifts(): Collection
    {
        return $this->gifts;
    }


    /**
     * Добавить подарок в заказ
     *
     *
     * @return $this
     */
    public function addGift(OrderGift $gift): self
    {
        if (!$this->gifts->contains($gift)) {
            $this->gifts[] = $gift;
            $gift->setOrder($this);
        }

        return $this;
    }


    /**
     * Удалить подарок из заказа
     *
     *
     * @return $this
     */
    public function removeGift(OrderGift $gift): self
    {
        if ($this->gifts->removeElement($gift)) {
            // set the owning side to null (unless already changed)
            if ($gift->getOrder() === $this) {
                $gift->setOrder(null);
            }
        }

        return $this;
    }


    /**
     * Вернуть товары в заказе
     *
     * @return Collection|OrderItem[]
     */
    public function getOrderItems(): Collection
    {
        return $this->OrderItems;
    }


    /**
     * Добавить товар в заказ
     *
     *
     * @return $this
     */
    public function addOrderItem(OrderItem $orderItem): self
    {
        if (!$this->OrderItems->contains($orderItem)) {
            $this->OrderItems[] = $orderItem;
            $orderItem->setCustomerOrder($this);
        }

        return $this;
    }


    /**
     * Удалить товар из заказа
     *
     *
     * @return $this
     */
    public function removeOrderItem(OrderItem $orderItem): self
    {
        if ($this->OrderItems->removeElement($orderItem)) {
            // set the owning side to null (unless already changed)
            if ($orderItem->getCustomerOrder() === $this) {
                $orderItem->setCustomerOrder(null);
            }
        }

        return $this;
    }


    /**
     * Вернуть код пункта самовывоза
     */
    public function getChosenPost(): ?string
    {
        return $this->chosenPost;
    }


    /**
     * Установить код пункта самовывоза
     */
    public function setChosenPost(?string $chosenPost): void
    {
        $this->chosenPost = $chosenPost;
    }


    /**
     * Вернуть стоимость доставки
     */
    public function getShippingCost(): int
    {
        return $this->shippingCost;
    }


    /**
     * Установить стоимость доставки
     */
    public function setShippingCost(int $shippingCost): void
    {
        $this->shippingCost = $shippingCost;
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
     * Вернуть тип скидки (купона)
     */
    public function getDiscountType(): ?int
    {
        return $this->discountType;
    }

    /**
     * Установить тип скидки (купона)
     */
    public function setDiscountType(?int $discountType): void
    {
        $this->discountType = $discountType;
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
     */
    public function setDiscountAmount(?int $discountAmount): void
    {
        $this->discountAmount = $discountAmount;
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

    /**
     * Вернуть знак скидки
     */
    #[Pure] public function getDiscountSign(): ?string
    {
        return match ($this->getDiscountType()) {
            Coupon::DISCOUNT_TYPE_PERCENT  => '%',
            Coupon::DISCOUNT_TYPE_CURRENCY => '₽',
        };
    }

    /**
     * Вернут текущий статус заказа в текстовом виде
     */
    public function getTextStatus(): string
    {
        return match ($this->status) {
            self::STATUS_NEW         => 'Новый',
            self::STATUS_IN_PROGRESS => 'В процессе',
            self::STATUS_DONE        => 'Выполнен',
            self::STATUS_CANCEL      => 'Отменён',
        };
    }


    /**
     * Вернуть ID в 1с
     */
    public function getExternal1cId(): ?string
    {
        return $this->external_1c_id;
    }


    /**
     * Установить ID в 1с
     */
    public function setExternal1cId(?string $external_1c_id): void
    {
        $this->external_1c_id = $external_1c_id;
    }

    /**
     * Вернуть дату удаления
     */
    public function getRemovedAt(): ?DateTimeImmutable
    {
        return $this->removedAt;
    }

    /**
     * Установить дату удаления
     */
    public function setRemovedAt(?DateTimeImmutable $removedAt): void
    {
        $this->removedAt = $removedAt;
    }

    /**
     * Вернуть флаг: Заказ удален
     */
    public function isRemoved(): bool
    {
        return ($this->removedAt instanceof DateTimeImmutable and $this->status == self::STATUS_REMOVED);
    }
}
