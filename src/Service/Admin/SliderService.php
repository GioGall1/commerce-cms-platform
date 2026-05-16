<?php
declare(strict_types=1);

namespace App\Service\Admin;

use App\Dto\Requests\Admin\ContentSliderRemoveSlideRequest;
use App\Dto\Requests\Admin\ContentSliderSaveSlideRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Slide;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;

class SliderService {

    private readonly ObjectManager   $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    ) {
        $this->entityManager   = $managerRegistry->getManager();
    }


    /**
     * Сохранить слайд
     *
     *
     */
    public function saveSlide(ContentSliderSaveSlideRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        if (!empty($request->slideId)) {
            $slide = $this->entityManager->getRepository(Slide::class)->find($request->slideId);
        } else {
            $slide = new Slide();
        }

        $slide->setImage($request->image);
        $slide->setIsPublished($request->isPublished);
        $slide->setStartDatetime($request->start_datetime);
        $slide->setEndDatetime($request->end_datetime);
        $slide->setUrl($request->url);

        try {
            $this->entityManager->persist($slide);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Слайд успешно сохранён.';
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->error = $e->getMessage();
        }

        return $response;
    }


    /**
     * Удалить слайд
     *
     *
     */
    public function removeSlide(ContentSliderRemoveSlideRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        $slide = $this->entityManager->getRepository(Slide::class)->find($request->slideId);

        if (empty($slide)) {
            $response = new ActionFailedResponse();
            $response->error = 'Слайд не найден';
        } else {
            $this->entityManager->remove($slide);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Слайд успешно удален.';
        }

        return $response;
    }

}
