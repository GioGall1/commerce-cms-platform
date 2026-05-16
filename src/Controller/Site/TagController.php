<?php
declare(strict_types=1);

namespace App\Controller\Site;

use Symfony\Bundle\SecurityBundle\Security;
use App\Entity\Brand;
use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\Category;
use App\Entity\PageExtra;
use App\Entity\Product;
use App\Entity\Tag;
use App\Service\Site\CartService;
use App\Service\Site\WishlistService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер статических страниц
 */
#[Route('/', name: 'site_tags_')]
class TagController extends SiteBaseController
{
    public function __construct
    (
        ManagerRegistry $managerRegistry,
        CartService     $cartService,
        RequestStack    $requestStack,
        Security        $security,
        WishlistService  $wishlistService,
        FormFactoryInterface $formFactory,
    ) {
        parent::__construct($managerRegistry, $requestStack, $security, $cartService, $wishlistService, $formFactory);

        $this->addTemplateVars(
            [
                'controller_name' => 'SiteTagController',
            ]
        );
    }


}
