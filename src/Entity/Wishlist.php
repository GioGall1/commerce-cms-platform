<?php

namespace App\Entity;

use App\Repository\WishlistRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Wishlist
 */
#[ORM\Entity(repositoryClass: WishlistRepository::class)]
class Wishlist
{
    /**
     * Идентификатор (не используем)
     * @see $wishlist_id
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    /**
     * Основной идентификатор корзины покупатель
     */
    #[ORM\Column(type: 'string', length: 255)]
    private ?string $wishlist_id = null;

    /**
     * Товары в Wishlist
     */
    #[ORM\ManyToMany(targetEntity: Product::class)]
    private Collection $WishlistItems;

    /**
     * User
     */
    #[ORM\OneToOne(inversedBy: 'wishlist', targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $User = null;

    public function __construct()
    {
        $this->WishlistItems = new ArrayCollection();
    }

    /**
     * Вернуть ID записи (не используется!)
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Вернуть Wishlist ID
     */
    public function getWishlistId(): ?string
    {
        return $this->wishlist_id;
    }

    /**
     * Устанговить Wishlist ID
     *
     *
     * @return $this
     */
    public function setWishlistId(string $wishlist_id): self
    {
        $this->wishlist_id = $wishlist_id;

        return $this;
    }

    /**
     * Вернуть товары из Wishlist
     *
     * @return Collection<int, Product>
     */
    public function getWishlistItems(): Collection
    {
        return $this->WishlistItems;
    }

    /**
     * Добавить товар в Wishlist
     *
     *
     * @return $this
     */
    public function addWishlistItem(Product $wishlistItem): self
    {
        if (!$this->WishlistItems->contains($wishlistItem)) {
            $this->WishlistItems->add($wishlistItem);
        }

        return $this;
    }

    /**
     * Удалить товар из Wishlist
     *
     *
     * @return $this
     */
    public function removeWishlistItem(Product $wishlistItem): self
    {
        $this->WishlistItems->removeElement($wishlistItem);

        return $this;
    }

    /**
     * Вернуть пользователя, которому принадлежит Wishlist
     */
    public function getUser(): ?User
    {
        return $this->User;
    }

    /**
     * Установить пользователя для Wishlist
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
     * Вернуть кол-во товаров в Wishlist
     */
    public function getNumProductInWishlist(): int
    {
        return $this->getWishlistItems()->count();
    }
}
