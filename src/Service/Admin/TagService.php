<?php
declare(strict_types=1);

namespace App\Service\Admin;

use App\Dto\Requests\Admin\TagSaveTagRequest;
use App\Dto\Requests\Admin\TagRemoveTagRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Tag;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;

/**
 * Сервис Тегов
 */
class TagService
{

    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    ) {
        $this->entityManager = $managerRegistry->getManager();
    }


    /**
     * Удалить тег
     *
     *
     */
    public function removeTag(TagRemoveTagRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        /** @var Tag $tag */
        $tag = $this->managerRegistry->getRepository(Tag::class)->findOneBy(
            [
                'id' => $request->tagId,
            ]
        );

        try {
            $this->entityManager->remove($tag);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Тег успешно удалён.';
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->error   = $e->getMessage();
            $response->message = 'Ошибка при удалении тега.';
        }

        return $response;
    }

    /**
     * Сохранить страницу
     */
    public function saveTag(TagSaveTagRequest $request): ActionFailedResponse|ActionSuccessResponse
    {

        if (!empty($request->tagId)) {
            /** @var Tag $tag */
            $tag = $this->managerRegistry->getRepository(Tag::class)->findOneBy(
                [
                    'id' => $request->tagId,
                ]
            );
        } else {
            $tag = new Tag();
        }

        $tag->setIsActive($request->isActive);
        $tag->setName($request->name);
        $tag->setAlias($request->alias);
        $tag->setMetaDescription($request->metaDescription);
        $tag->setMetaTitle($request->metaTitle);


        try {
            $this->entityManager->persist($tag);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Тег успешно сохранён.';
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->message = 'Не удалось сохранить тег.';
            $response->error = $e->getMessage();
        }

        return $response;
    }
}
