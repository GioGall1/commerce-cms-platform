<?php
declare(strict_types=1);

namespace App\Controller\Admin\Slider;

use App\Controller\Admin\AdminBaseController;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Slide;
use App\Entity\Tag;
use App\Form\Admin\ContentBlogPostForm;
use App\Form\Admin\ContentSliderRemoveSlideForm;
use App\Form\Admin\ContentSliderSaveSlideForm;
use App\Service\Admin\SliderService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use JetBrains\PhpStorm\Pure;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер слайдера
 */
#[Route('/admin/slider', name: 'admin_slider_')]
class AdminSliderController extends AdminBaseController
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
                'controller_name' => 'AdminSliderController',
            ]
        );
    }

    /**
     * Список слайдеров
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $slides = $this->managerRegistry->getRepository(Slide::class)->findAll();

        $this->addTemplateVars(
            [
                'slides'          => $slides,
            ]
        );

        return $this->render('admin/slider/list.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Добавление слайда
     *
     *
     */
    #[Route('/add', name: 'add')]
    public function addSlide() : Response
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
        return $this->render('admin/slider/add.html.twig', $this->getTemplateVars());
    }


    /**
     * Действие: Удалить слайд
     *
     *
     */
    #[Route('/remove/{slideId}', name: 'remove')]
    public function removeSlide(int $slideId, Request $request): Response
    {
        return $this->process(
            $request,
            SliderService::class,
            'removeSlide',
            ContentSliderRemoveSlideForm::class,
        );
    }


    /**
     * Страница: Редактирование слайдера
     *
     *
     */
    #[Route('/edit/{slideId}', name: 'edit')]
    public function editSlide(int $slideId): Response
    {
        $tags = $this->managerRegistry->getRepository(Tag::class)->findBy(
            [
                'isActive' => true,
            ]
        );

        $slide = $this->managerRegistry->getRepository(Slide::class)->find($slideId);

        $this->addTemplateVars(
            [
                'tags'            => $tags,
                'slide'           => $slide,
            ]
        );

        return $this->render('admin/slider/edit.html.twig', $this->getTemplateVars());
    }

    /**
     * Сохранить слайд
     *
     *
     * @param Request $request
     *
     * @return bool|JsonResponse|Response
     * @throws \JsonException
     */
    #[Route('/save', name: 'save')]
    public function saveSlide(Request $request): JsonResponse|bool|Response
    {
       return $this->process(
            $request,
            SliderService::class,
            'saveSlide',
            ContentSliderSaveSlideForm::class,
        );
    }


}
