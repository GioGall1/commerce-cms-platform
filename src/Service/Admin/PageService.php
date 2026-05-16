<?php
declare(strict_types=1);

namespace App\Service\Admin;

use App\Dto\Requests\Admin\ContentPageRemoveRequest;
use App\Dto\Requests\Admin\ContentPageSaveRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Page;
use App\Entity\PageExtra;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Сервис для методов API-тега BlackLists
 */
class PageService
{

    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry,
        RequestStack $requestStack,
    ) {
        $this->entityManager = $managerRegistry->getManager();
    }


    /**
     * Удалить страницу
     *
     *
     */
    public function removePage(ContentPageRemoveRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        /** @var Page $page */
        $page = $this->managerRegistry->getRepository(Page::class)->findOneBy(
            [
                'id' => $request->pageId,
            ]
        );

        if (empty($page)) {
            $response = new ActionFailedResponse();
            $response->error = 'Слайд не найден';
        } else {
            $this->entityManager->remove($page);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Слайд успешно удален.';
        }

        return $response;
    }

    /**
     * Сохранить страницу
     *
     *
     */
    public function savePage(ContentPageSaveRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        if (!empty($request->pageId)) {
            $page = $this->entityManager->getRepository(Page::class)->find($request->pageId);
            $pageExtra = $page->getPageExtra();
        } else {
            $page      = new Page();
            $pageExtra = new PageExtra();

            $page->setPageExtra($pageExtra);
            $pageExtra->setPage($page);
        }

        $page->setIsActive($request->isPublished);
        $pageExtra->setTitle($request->title);
        $pageExtra->setAlias($request->alias);
        $pageExtra->setBody($request->body);

        try {
            $this->entityManager->persist($page);
            $this->entityManager->persist($pageExtra);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Страница успешно сохранена.';


        } catch (Exception) {
            $response = new ActionFailedResponse();
            $response->error = 'Не удалось сохранить страницу';
        }

        return $response;
    }
}
