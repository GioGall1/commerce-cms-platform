<?php
declare(strict_types=1);

namespace App\Service\Admin;

use App\Dto\Requests\Admin\CustomBlockRemoveRequest;
use App\Dto\Requests\Admin\CustomBlockSaveRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\CustomBlock;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;


class CustomBlockService {

    private readonly ObjectManager   $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    ) {
        $this->entityManager   = $managerRegistry->getManager();
    }


    /**
     * Сохранить CustomBLock
     */
    public function saveCustomBlock(CustomBlockSaveRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        if(!empty($request->customBlockId)) {
            $customBlock = $this->entityManager->getRepository(CustomBlock::class)->find($request->customBlockId);
        } else {
            $customBlock = new CustomBlock();
        }

        $customBlock->setUrl($request->url);
        $customBlock->setBody($request->body);
        $customBlock->setCustomBlockDescription($request->customBlockDescription);
        $customBlock->setTitle($request->title);
        $customBlock->setWeight($request->weight);

        try {
            $this->entityManager->persist($customBlock);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Блок успешно сохранён.';
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->error = $e->getMessage();
        }

        return $response;
    }

    /**
     * Действие: Удаление CustomBlock
     */
    public function removeCustomBlock(CustomBlockRemoveRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        $customBlock = $this->entityManager->getRepository(CustomBlock::class)->find($request->customBlockId);

        if (empty($customBlock)) {
            $response = new ActionFailedResponse();
            $response->error = 'CustomBlock не найден';
        } else {
            $this->entityManager->remove($customBlock);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'CustomBlock успешно удален.';
        }

        return $response;
    }
}
