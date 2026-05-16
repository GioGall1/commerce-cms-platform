<?php
declare(strict_types=1);

namespace App\Controller\Site;

use Symfony\Bundle\SecurityBundle\Security;
use App\Entity\Post;
use App\Entity\Product;
use App\Service\Site\CartService;
use App\Service\Site\WishlistService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер поиска на сайте
 */
#[Route('/search', name: 'site_search_')]
class SearchController extends SiteBaseController
{
    public function __construct(
        ManagerRegistry $managerRegistry,
        RequestStack    $requestStack,
        Security        $security,
        CartService     $cartService,
        WishlistService  $wishlistService,
        FormFactoryInterface $formFactory,
    )
    {
        parent::__construct($managerRegistry, $requestStack, $security, $cartService, $wishlistService, $formFactory);

        $this->addTemplateVars(
            [
                'controller_name' => 'SearchController',
            ]
        );
    }


    /**
     * Страница: Результаты поиска
     *
     *
     */
    #[Route('/items', name: 'index', methods: 'GET')]
    public function searchResult(Request $request): Response
    {
        $posts = $this->managerRegistry->getRepository(Post::class)->findBy(
            [
                'isActive' => 1,
            ]
        );

        $products = [];
        if (!empty($request->query->get('search')))
        {
            $searchParam = '%'.$request->query->get('search').'%';

            $qb = $this->managerRegistry->getRepository(Product::class)->createQueryBuilder('p');

            $qb->where('p.name LIKE :search')->setParameter('search', $searchParam);
            $qb->orWhere('p.sku LIKE :search')->setParameter('search', $searchParam);

            $qb->andWhere('p.isActive = 1')
               ->andWhere('p.availableForPurchase = 1')
               ->setParameter('search', '%'.$request->query->get('search').'%');


            /** @var Product[] $products */
            $products =  $qb->getQuery()->getResult();
        }

        $this->addTemplateVars(
            [
                'posts'         => $posts,
                'products'      => $products,
                'countProducts' => count($products),
            ]
        );

        return $this->render('site/search.html.twig', $this->getTemplateVars());
    }

}
