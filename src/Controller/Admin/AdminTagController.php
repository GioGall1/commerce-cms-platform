<?php
declare(strict_types=1);

namespace App\Controller\Admin;


use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Tag;
use App\Form\Admin\TagRemoveTagForm;
use App\Form\Admin\TagSaveTagForm;
use App\Service\Admin\TagService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер статических страниц
 */
#[Route('/admin/tags', name: 'admin_tags_')]
class AdminTagController extends AdminBaseController
{
    public function __construct(
        FormErrorsService $formErrorsService,
        ManagerRegistry $managerRegistry,
        RequestStack $requestStack,
    )
    {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminTagController',
            ]
        );
    }

    /**
     * Админка: Страница списка тегов
     */
    #[Route('/', name: 'list')]
    public function index(): Response
    {
        $tags = $this->managerRegistry->getRepository(Tag::class)->findAll();

        $this->addTemplateVars(
            [
                'tags' => $tags,
            ]
        );

        return $this->render('admin/tags/list.html.twig', $this->getTemplateVars());
    }

    /**
     * Список страниц
     */
    #[Route('/add', name: 'add')]
    public function addTag() : Response
    {
        return $this->render('admin/tags/add.html.twig', $this->getTemplateVars());
    }


    /**
     * Редактирование страницы
     */
    #[Route('/edit/{tagId}', name: 'edit')]
    public function editTag(int $tagId): Response
    {
        $tag = $this->managerRegistry->getRepository(Tag::class)->findOneBy(
            [
                'id' => $tagId,
            ]
        );

        $this->addTemplateVars(
            [
                'tag' => $tag,
            ]
        );

        return $this->render('admin/tags/edit.html.twig', $this->getTemplateVars());
    }

    /**
     * Действие: Удалить тег
     */
    #[Route('/remove/{tagId}', name: 'remove')]
    public function removeTag(Request $request): Response
    {
        return $this->process(
            $request,
            TagService::class,
            'removeTag',
            TagRemoveTagForm::class,
        );
    }

    /**
     * Действие: Сохранить тег
     */
    #[Route('/save', name: 'save')]
    public function saveTag(Request $request): Response
    {
        return $this->process(
            $request,
            TagService::class,
            'saveTag',
            TagSaveTagForm::class,
        );
    }

}
