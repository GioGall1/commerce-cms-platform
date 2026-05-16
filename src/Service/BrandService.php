<?php
declare(strict_types=1);

namespace App\Service;


use App\Dto\Requests\Admin\Brands\ShopBrandChangeStatusRequest;
use App\Dto\Requests\Admin\Brands\ShopBrandLoadLogoRequest;
use App\Dto\Requests\Admin\ShopSaveBrandRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Dto\Response\Api\Brands\ApiSaveBrandResponse;
use App\Entity\Brand;
use App\Entity\Tag;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;
use Throwable;


/**
 * Управление брендами
 */
class BrandService
{

    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    )
    {
        $this->entityManager = $managerRegistry->getManager();
    }


    /**
     * Сохранить бренд
     *
     * @param ShopSaveBrandRequest $request
     *
     * @return ApiSaveBrandResponse
     */
    public function saveBrand(ShopSaveBrandRequest $request): ApiSaveBrandResponse
    {
        if ($request->brandId) {
            $brand = $this->managerRegistry->getRepository(Brand::class)->findOneBy(
                [
                    'id' => $request->brandId,
                ]
            );
        } else {
            $brand = new Brand();
        }

        $brand->setIsPublished($request->isPublished);
        $brand->setName($request->name);
        $brand->setAlias($request->alias);
        $brand->setMetaTitle($request->meta_title);
        $brand->setMetaDescription($request->meta_description);
        // todo: ???  $brand->setLogo($request->logo);

        $brand->setDescription($request->description);
        // очистим теги и добавим заново актуальные
        $brand->getTags()->clear();
        foreach ($request->tags as $tag) {
            $tag = $this->managerRegistry->getRepository(Tag::class)->findOneBy(
                [
                    'id' => $tag,
                ]
            );

            $brand->addTag($tag);
        }


        $response = new ApiSaveBrandResponse();
        try {
            $this->entityManager->persist($brand);
            $this->entityManager->flush();

            $response->message = 'Бренд успешно сохранён.';
            $response->brandId = $brand->getId();
            $response->isOk    = true;
        } catch (Throwable $e) {
            $response->isOk    = false;
            $response->error   = $e->getMessage();
            $response->message = 'Не удалось сохранить бренд.';
        }

        return $response;
    }

    /**
     * Удалить бренд
     *
     * @param int $brandId
     *
     * @return bool
     */
    public function removeBrand(int $brandId): bool
    {
        $brand = $this->managerRegistry->getRepository(Brand::class)->findOneBy(
            [
                'id' => $brandId,
            ]
        );
        $this->entityManager->remove($brand);
        $this->entityManager->flush();

        return true;
    }


    /**
     * Загрузка логотипа
     *
     * @return void
     */
    public function loadBrandLogo(ShopBrandLoadLogoRequest $request)
    {
        var_dump($request);
        exit();
    }

    /**
     * Поменять статус isActive бренда
     *
     * @param ShopBrandChangeStatusRequest $request
     *
     * @return ActionFailedResponse|ActionSuccessResponse
     */
    public function changeStatusIsActive(ShopBrandChangeStatusRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        $brand = $this->entityManager->getRepository(Brand::class)->findOneBy([
            'id' => $request->brandId,
        ]);


        try {
            if (!$brand) {
                throw new Exception('Запрошенный бренд не найден');
            }

            $brand->setIsPublished($request->newStatus);

            $this->entityManager->persist($brand);
            $this->entityManager->flush();

            $response          = new ActionSuccessResponse();
            $response->message = 'Статус активности изменен';
        } catch (Exception $e) {
            $response          = new ActionFailedResponse();
            $response->message = 'Не удалось поменять статус активности бренда';
            $response->error   = $e->getMessage();
        }

        return $response;
    }

}
