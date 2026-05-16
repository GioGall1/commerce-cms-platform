<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\GiftInOrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Акция: Подарок при заказе
 */
#[ORM\Entity(repositoryClass: GiftInOrderRepository::class)]
class GiftInOrder
{
    /**
     * Идентификатор акции
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    /**
     * Названии акции
     */
    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    /**
     * Флаг: Активен
     */
    #[ORM\Column(type: 'boolean')]
    private bool $isActive;

    /**
     * Условие акции: Сумма заказа ДО
     */
    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int  $orderAmountTo = null;

    /**
     * Условие акции: Сумма заказа ОТ
     */
    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $orderAmountFrom = null;

    /**
     * Товары доступные в качестве подарка
     */
    #[ORM\ManyToMany(targetEntity: Product::class, inversedBy: 'giftPromotions')]
    private Collection $gifts;

    public function __construct()
    {
        $this->gifts = new ArrayCollection();
    }

    /**
     * Вернуть идентификатор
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
     *
     * @return $this
     */
    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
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
     * Вернуть условие: сумма заказа ДО
     */
    public function getOrderAmountTo(): ?int
    {
        return $this->orderAmountTo;
    }

    /**
     * Установить условие: сумма заказа ДО
     *
     *
     * @return $this
     */
    public function setOrderAmountTo(?int $orderAmountTo): self
    {
        $this->orderAmountTo = $orderAmountTo;

        return $this;
    }

    /**
     * Вернуть условие: сумма заказа ОТ
     */
    public function getOrderAmountFrom(): ?int
    {
        return $this->orderAmountFrom;
    }

    /**
     * Установить условие: сумма заказа ОТ
     *
     *
     * @return $this
     */
    public function setOrderAmountFrom(?int $orderAmountFrom): self
    {
        $this->orderAmountFrom = $orderAmountFrom;

        return $this;
    }

    /**
     * Вернуть подарки по текущей акции
     *
     * @return Collection<int, Product>
     */
    public function getGifts(): Collection
    {
        return $this->gifts;
    }

    /**
     * Добавить подарок
     *
     *
     * @return $this
     */
    public function addGift(Product $gift): self
    {
        if (!$this->gifts->contains($gift)) {
            $this->gifts[] = $gift;
        }

        return $this;
    }

    /**
     * Удалить подарок
     *
     *
     * @return $this
     */
    public function removeGift(Product $gift): self
    {
        $this->gifts->removeElement($gift);

        return $this;
    }
}
