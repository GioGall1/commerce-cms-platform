<?php
declare(strict_types=1);

namespace App\Controller\Site;


use Symfony\Bundle\SecurityBundle\Security;
use App\Entity\Post;
use App\Service\Site\CartService;
use App\Service\Site\WishlistService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер статических страниц
 */
#[Route('/blog', name: 'site_blog_')]
class BlogController extends SiteBaseController
{
    public function __construct
    (
        ManagerRegistry $managerRegistry,
        Security        $security,
        CartService     $cartService,
        RequestStack    $requestStack,
        WishlistService  $wishlistService,
        FormFactoryInterface $formFactory,
    )
    {
        parent::__construct($managerRegistry, $requestStack, $security, $cartService, $wishlistService, $formFactory);

        $this->addTemplateVars(
            [
                'controller_name' => 'BlogController',
            ]
        );
    }

    /**
     * Главная страница Блога (Список записей)
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $posts = $this->managerRegistry->getRepository(Post::class)->findBy(
            [
                'isActive' => true,
            ],
            ['createdAt' => 'DESC'],
        );

        $this->addTemplateVars(
            [
                'posts' => $posts,
            ]
        );

        return $this->render('site/blog/index.html.twig', $this->getTemplateVars());
    }

    /**
     * Страница Записи в блоге
     *
     *
     */
    #[Route('/post/{alias}', name: 'post')]
    public function post(string $alias): Response
    {
        $post = $this->managerRegistry->getRepository(Post::class)->findOneBy(
            [
                'alias' => $alias
            ]
        );

       $this->addTemplateVars([
            'post' => $post,
        ]);

        return $this->render('site/blog/post.html.twig', $this->getTemplateVars());
    }

}
