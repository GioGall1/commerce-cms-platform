<?php
declare(strict_types=1);

namespace App\Controller\Admin\Blog;

use App\Controller\Admin\AdminBaseController;
use App\Dto\Response\Api\Blog\ApiBlogGetPostsResponse;
use App\Dto\Response\Api\Blog\ApiPostCommon;
use App\Entity\Post;
use App\Entity\Tag;
use App\Form\Admin\Blog\BlogPostChangeStatusForm;
use App\Form\Admin\ContentBlogPostForm;
use App\Service\Admin\BlogService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер Блога
 */
#[Route('/admin/blog', name: 'admin_blog_')]
class AdminBlogController extends AdminBaseController
{
    private ObjectManager $entityManager;

    public function __construct
    (
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
    )
    {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);
        $this->entityManager = $this->managerRegistry->getManager();

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminBlogController',
            ]
        );
    }

    /**
     * Страница: Список постов
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $posts = $this->managerRegistry->getRepository(Post::class)->findAll();

        $this->addTemplateVars(
            [
                'posts' => $posts,
            ]
        );

        return $this->render('admin/blog/list.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Добавление поста
     *
     *
     */
    #[Route('/post/add', name: 'post_add')]
    public function addPost() : Response
    {
        $tags = $this->managerRegistry->getRepository(Tag::class)->findBy(
            [
                'isActive' => true,
            ]
        );
        $this->addTemplateVars(
            [
                'tags' => $tags,
            ]
        );
        return $this->render('admin/blog/add.html.twig', $this->getTemplateVars());
    }


    /**
     * Действие: Удалить пост
     *
     *
     */
    #[Route('/post/remove/{postId}', name: 'post_remove')]
    public function removePost(int $postId): Response
    {
        // todo: Удаление поста
        return $this->render('admin/blog/edit.html.twig', [
            'controller_name' => 'AdminBlogController',
        ]);
    }


    /**
     * Страница: Редактирование поста
     *
     *
     */
    #[Route('/post/edit/{postId}', name: 'post_edit')]
    public function editPost(int $postId): Response
    {
        $post = $this->managerRegistry->getRepository(Post::class)->findOneBy(
            [
                'id' => $postId,
            ]
        );

        $tags = $this->managerRegistry->getRepository(Tag::class)->findBy(
            [
                'isActive' => true,
            ]
        );

        $this->addTemplateVars(
            [
                'post' => $post,
                'tags' => $tags,
            ]
        );

        return $this->render('admin/blog/edit.html.twig', $this->getTemplateVars());
    }

    /**
     * Действие: Сохранение поста
     *
     *
     * @param Request $request
     *
     * @return bool|JsonResponse|Response
     * @throws \JsonException
     */
    #[Route('/post/save', name: 'post_save')]
    public function savePost(Request $request): JsonResponse|bool|Response
    {
        return $this->process(
            $request,
            BlogService::class,
            'savePost',
            ContentBlogPostForm::class,
        );
    }

    /**
     * Страница: Список купонов
     */
    #[Route('/api/blog/posts', name: 'ajax')]
    public function apiGetCoupons(Request $request) : Response
    {
        $qb = $this->entityManager->getRepository(Post::class)->createQueryBuilder('t');
        $countFiltered = count($qb->getQuery()->getResult());

        if (!empty($request->get('searchValue'))) {
            $qb->where('t.content LIKE :search')->setParameter('search', '%'.$request->get('searchValue').'%');
        }
        $apiBlogGetPostsResponse = new ApiBlogGetPostsResponse();

        $paginator = new \App\Utils\Paginator($qb);
        $apiBlogGetPostsResponse->data = [];
        $apiBlogGetPostsResponse->recordsTotal =  $this->entityManager->getRepository(Post::class)->count([]);
        $apiBlogGetPostsResponse->recordsFiltered = $countFiltered;

        $page = ($request->get('start') / $request->get('length')) + 1;
        /** @var Post $post */
        foreach ($paginator->pagination($page)->getResult() as $post) {
            unset($apiTickerCommon);

            $apiTickerCommon = new ApiPostCommon();
            $apiTickerCommon->id = $post->getId();
            $apiTickerCommon->title = $post->getTitle();
            $apiTickerCommon->alias = $post->getAlias();
            $apiTickerCommon->isPublished = $post->getIsActive();
            $apiTickerCommon->createdAt = $post->getCreatedAt()->format('Y-m-d');



            $apiBlogGetPostsResponse->data[] = $apiTickerCommon;
        }
        return $this->json($apiBlogGetPostsResponse);
    }


    /**
     * Действие: Поменять статус записи в блоге
     */
    #[Route('/api/ticker/change-status', name: 'post_change_status')]
    public function apiChangePostStatus(Request $request): Response
    {
        return $this->process(
            $request,
            BlogService::class,
            'changeStatusIsActive',
            BlogPostChangeStatusForm::class,
        );
    }

}
