<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\UserRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Пользователь
 */
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    /**
     * Идентификатор
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    /**
     * ФИО покупателя
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'ФИО'])]
    private ?string $fio = '';

    /**
     * Телефон покупателя
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'Телефон'])]
    private ?string $phone = null;


    /**
     * Email
     */
    #[ORM\Column(type: 'string', length: 180, unique: true)]
    private string $email;

    /**
     * Роли
     */
    #[ORM\Column(type: 'json')]
    private array $roles = [];

    /**
     * Пароль
     *
     * @var string The hashed password
     */
    #[ORM\Column(type: 'string')]
    private string $password;

    #[ORM\OneToOne(targetEntity: Cart::class, mappedBy: 'User', cascade: ['persist', 'remove'])]
    private ?Cart $cart = null;

    /**
     * Заказы покупателя
     */
    #[ORM\OneToMany(targetEntity: Order::class, mappedBy: 'User')]
    private Collection $Orders;

    /**
     * Флаг: Согласие на подписку и оповещения
     */
    #[ORM\Column(type: 'boolean')]
    private bool $agreeNewsletter;

    /**
     * Флаг: Email подтвержден
     */
    #[ORM\Column(type: 'boolean')]
    private bool $emailConfirmed;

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

    #[ORM\OneToOne(mappedBy: 'User', cascade: ['persist', 'remove'])]
    private ?Wishlist $wishlist = null;


    public function __construct()
    {
        $this->Orders = new ArrayCollection();
    }

    /**
     * Вернуть идентификатор
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Вернуть ФИО
     */
    public function getFio(): ?string
    {
        return $this->fio;
    }

    /**
     * Вернуть телефон покупателя
     */
    public function getPhone(): ?string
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
     * Установить ФИО
     */
    public function setFio(string $fio): void
    {
        $this->fio = $fio;
    }


    /**
     * Вернуть email
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * Установить email
     *
     *
     * @return $this
     */
    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Вернуть идентификатор пользователя
     *
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    /**
     * Вернуть имя пользователя (емейл)
     *
     * @deprecated since Symfony 5.3, use getUserIdentifier instead
     */
    public function getUsername(): string
    {
        return (string) $this->email;
    }

    /**
     * Вернуть роли
     *
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * Установить роли
     *
     *
     * @return $this
     */
    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * Вернуть пароль
     *
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * Установить пароль
     *
     *
     * @return $this
     */
    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Returning a salt is only needed, if you are not using a modern
     * hashing algorithm (e.g. bcrypt or sodium) in your security.yaml.
     *
     * @see UserInterface
     */
    public function getSalt(): ?string
    {
        return null;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials()
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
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
        // unset the owning side of the relation if necessary
        if ($cart === null && $this->cart !== null) {
            $this->cart->setUser(null);
        }

        // set the owning side of the relation if necessary
        if ($cart !== null && $cart->getUser() !== $this) {
            $cart->setUser($this);
        }

        $this->cart = $cart;

        return $this;
    }

    /**
     * Вернуть заказы покупателя
     *
     * @return Collection|Order[]
     */
    public function getOrders(): Collection
    {
        return $this->Orders;
    }

    /**
     * Добавить заказ
     *
     *
     * @return $this
     */
    public function addOrder(Order $order): self
    {
        if (!$this->Orders->contains($order)) {
            $this->Orders[] = $order;
            $order->setUser($this);
        }

        return $this;
    }

    /**
     * Удалить заказ
     *
     *
     * @return $this
     */
    public function removeOrder(Order $order): self
    {
        if ($this->Orders->removeElement($order)) {
            // set the owning side to null (unless already changed)
            if ($order->getUser() === $this) {
                $order->setUser(null);
            }
        }

        return $this;
    }

    /**
     * Вернуть флаг подписки на оповещения
     */
    public function isAgreeNewsletter(): bool
    {
        return $this->agreeNewsletter;
    }

    /**
     * Установить флаг подписки на оповещения
     */
    public function setAgreeNewsletter(bool $agreeNewsletter): void
    {
        $this->agreeNewsletter = $agreeNewsletter;
    }

    /**
     * Вернуть флаг подтверждения электронной почты
     */
    public function isEmailConfirmed(): bool
    {
        return $this->emailConfirmed;
    }

    /**
     * Установить флаг подтверждения электронной почты
     */
    public function setEmailConfirmed(bool $emailConfirmed): void
    {
        $this->emailConfirmed = $emailConfirmed;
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
     * Вернуть токен для подтверждения емейла
     */
    public function getEmailConfirmToken(): string
    {
        $md5 = md5($this->getEmail() . $this->getCreatedAt()->format('Y-m-d H:i:s'));

        return substr(strtr(base64_encode(hex2bin($md5)),'+/',"_-"),0,-2);
    }

    public function getWishlist(): ?Wishlist
    {
        return $this->wishlist;
    }

    public function setWishlist(?Wishlist $wishlist): self
    {
        // unset the owning side of the relation if necessary
        if ($wishlist === null && $this->wishlist !== null) {
            $this->wishlist->setUser(null);
        }

        // set the owning side of the relation if necessary
        if ($wishlist !== null && $wishlist->getUser() !== $this) {
            $wishlist->setUser($this);
        }

        $this->wishlist = $wishlist;

        return $this;
    }

}
