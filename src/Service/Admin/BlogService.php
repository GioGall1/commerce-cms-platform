<?php
declare(strict_types=1);

namespace App\Service\Admin;

use App\Dto\Requests\Admin\ContentBlogPostSaveRequest;
use App\Dto\Requests\Api\Blog\BlogPostChangeStatusRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Page;
use App\Entity\Post;
use App\Entity\Tag;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;

/**
 * Сервис для методов API-тега BlackLists
 */
class BlogService
{

    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    )
    {
        $this->entityManager   = $managerRegistry->getManager();
    }

    /**
     * Редактировать запись
     *
     *
     */
    public function savePost(ContentBlogPostSaveRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        try {
            if (!empty($request->postId)) {
                /** @var Page $page */
                $post = $this->managerRegistry->getRepository(Post::class)->findOneBy(
                    [
                        'id' => $request->postId,
                    ]
                );
            } else {
                $post = new Post();
            }

            $post->setIsActive($request->isPublished);
            $post->setTitle($request->title);
            $post->setAlias($request->alias);
            $post->setBody($request->body);
            $post->setImage($request->image);


            // очистим теги и добавим заново актуальные
            $post->getTags()->clear();
            foreach ($request->tags as $tag) {
                $tag = $this->managerRegistry->getRepository(Tag::class)->findOneBy(
                    [
                        'id' => $tag,
                    ]
                );

                $post->addTag($tag);
            }

            $this->entityManager->persist($post);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Пост успешно сохранён.';
        } catch (\Exception $e) {
            $response = new ActionFailedResponse();
            $response->error = $e->getMessage();
            $response->message = 'Не удалось сохранить пост в блоге..';
        }

        return $response;
    }


    /**
     * Удалить запись
     */
    public function removePost()
    {
        // todo: Удаление поста в блоге
    }



    /**
     * Поменять статус isActive тикера (бегущей строки)
     *
     * @param BlogPostChangeStatusRequest $request
     *
     * @return ActionFailedResponse|ActionSuccessResponse
     */
    public function changeStatusIsActive(BlogPostChangeStatusRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        /** @var Post $post */
        $post = $this->entityManager->getRepository(Post::class)->findOneBy([
            'id' => $request->postId,
        ]);


        try {
            if (!$post) {
                throw new Exception('Запрошенный тикер не найден');
            }

            $post->setIsActive($request->newStatus);

            $this->entityManager->persist($post);
            $this->entityManager->flush();

            $response          = new ActionSuccessResponse();
            $response->message = 'Запись опубликована';
        } catch (Exception $e) {
            $response          = new ActionFailedResponse();
            $response->message = 'Не удалось опубликовать запись';
            $response->error   = $e->getMessage();
        }

        return $response;
    }


}
