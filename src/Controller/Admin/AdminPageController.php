<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Page;
use App\Form\Admin\ContentPageRemovePageForm;
use App\Form\Admin\ContentSavePageForm;
use App\Service\Admin\PageService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use JetBrains\PhpStorm\Pure;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер статических страниц
 */
#[Route('/admin/page', name: 'admin_page_')]
class AdminPageController extends AdminBaseController
{
    public function __construct
    (
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
    )
    {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminPageController',
            ]
        );
    }

    /**
     * Список страниц
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $pages = $this->managerRegistry->getRepository(Page::class)->findAll();

        $this->addTemplateVars(
            [
                'pages' => $pages,
            ]
        );

        return $this->render('admin/page/list.html.twig', $this->getTemplateVars());
    }


    /**
     * Добавление страницы
     *
     *
     */
    #[Route('/add', name: 'add')]
    public function addPage() : Response
    {
        return $this->render('admin/page/add.html.twig', $this->getTemplateVars());
    }


    /**
     * Удалить страницу
     *
     *
     */
    #[Route('/page/remove/{pageId}', name: 'remove')]
    public function removePage(int $pageId, Request $request): Response
    {
        return $this->process(
            $request,
            PageService::class,
            'savePage',
            ContentPageRemovePageForm::class,
            'admin_page_index',
        );
    }


    /**
     * Редактирование страницы
     *
     *
     */
    #[Route('/edit/{pageId}', name: 'edit')]
    public function editPage(int $pageId): Response
    {
        $page = $this->managerRegistry->getRepository(Page::class)->findOneBy(
            [
                'id' => $pageId,
            ]
        );

        $this->addTemplateVars(
            [
                'page' => $page,
            ]
        );

        return $this->render('admin/page/edit.html.twig', $this->getTemplateVars());
    }

    /**
     * Сохранить страницу
     *
     *
     * @return bool|JsonResponse|Response
     */
    #[Route('/save', name: 'save')]
    public function savePage(Request $request): JsonResponse|bool|Response
    {
        return $this->process(
            $request,
            PageService::class,
            'savePage',
            ContentSavePageForm::class,
            'admin_page_index',
        );
    }


}
