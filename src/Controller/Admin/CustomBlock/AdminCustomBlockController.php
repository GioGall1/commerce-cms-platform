<?php
declare(strict_types=1);

namespace App\Controller\Admin\CustomBlock;

use App\Controller\Admin\AdminBaseController;
use App\Entity\CustomBlock;
use App\Entity\Tag;
use App\Entity\Ticker;
use App\Form\Admin\ContentCustomBlockSaveForm;
use App\Form\Admin\CustomBlockRemoveForm;
use App\Service\Admin\CustomBlockService;
use App\Service\FormErrorsService;
use Symfony\Bridge\Doctrine\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 *  Контроллер CustomBlock
 */
#[Route('/admin/customBlock', name: 'admin_customBlock_')]
class AdminCustomBlockController extends AdminBaseController
{
    public function __construct
    (
        FormErrorsService                     $formErrorsService,
        \Doctrine\Persistence\ManagerRegistry $managerRegistry,
        RequestStack                          $requestStack,
    )
    {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminSeoController',
            ]
        );
    }

    /**
     * Список строк
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $customBlock = $this->managerRegistry->getRepository(CustomBlock::class)->findAll();

        $this->addTemplateVars(
            [
                'customBlock' => $customBlock
            ]
        );

        return $this->render('admin/customBlock/list.html.twig', $this->getTemplateVars());
    }

    /**
     * Страница добавления CustomBlock
     *
     *
     */
    #[Route('/add', name: 'add')]
    public function addSeo() : Response
    {
        return $this->render('admin/customBlock/add.html.twig', $this->getTemplateVars());
    }


    #[Route('edit/{customBlockId}', name: 'edit' )]
    public function editCustomBloсk(int $customBlockId): Response
    {
        $customBlock = $this->managerRegistry->getRepository(CustomBlock::class)->find($customBlockId);

        $this->addTemplateVars(
            [
            'customBlock' => $customBlock,
            ]
        );

        return $this->render('admin/CustomBlock/edit.html.twig', $this->getTemplateVars());
    }

    /**
     * Действие: Сохранение CustomBlock
     *
     *
     */
    #[Route('save', name: 'save')]
    public function saveCustomBlock(Request $request): Response
    {
        return $this->process(
            $request,
            CustomBlockService::class,
            'saveCustomBlock',
            ContentCustomBlockSaveForm::class,
            'admin_customBlock_index',
        );
    }

    /**
     * Действие: Удаление Custom Block
     *
     *
     *
     */
    #[Route('/remove/{customBlockId}', name: 'remove')]
    public function removeCustomBlock(int $customBlockId, Request $request): Response
    {
        return $this->process(
            $request,
            CustomBlockService::class,
            'removeCustomBlock',
            CustomBlockRemoveForm::class
        );
    }
}
