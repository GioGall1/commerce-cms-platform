<?php
declare(strict_types=1);

namespace App\Service\Site;

use Symfony\Bundle\SecurityBundle\Security;
use App\Entity\Cart;
use App\Entity\Product;
use App\Entity\Wishlist;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\HttpFoundation\RequestStack;


/**
 * Сервис Корзины
 */
class WishlistService
{
    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry,
        private readonly Security        $security,
        private readonly RequestStack    $requestStack,
    )
    {
        $this->entityManager   = $managerRegistry->getManager();
    }


    /**
     * Вернуть Wishlist пользователя
     */
    public function getUserWishlist(): Wishlist|null
    {
        $this->requestStack->getSession()->set('wishlistId', $this->requestStack->getSession()->getId());

        if (!empty($this->security->getUser())) {
            $wishlistId = $this->security->getUser()->getUserIdentifier();
        } else {
            $wishlistId = $this->requestStack->getSession()->getId();
        }

        $userWishlist = $this->managerRegistry->getRepository(Wishlist::class)->findOneBy(
            [
                'wishlist_id' => $wishlistId,
            ]
        );


        if (empty($userWishlist)) {
            $userWishlist = new Wishlist();
            $userWishlist->setWishlistId($wishlistId);
        }

        return $userWishlist;
    }

    /**
     * Добавить продукт в Wishlist
     *
     *
     * @return true
     */
    public function addProductToWishlist(Product $product, Wishlist $wishlist): bool
    {
        $wishlist->addWishlistItem($product);

        $this->entityManager->persist($wishlist);
        $this->entityManager->flush();

        return true;
    }


    /**
     * Удалить товар из Wishlist
     *
     *
     * @return true
     */
    public function removeProductToWishlist(Product $product, Wishlist $wishlist): bool
    {
        $wishlist->removeWishlistItem($product);

        $this->entityManager->persist($wishlist);
        $this->entityManager->flush();

        return true;
    }




}