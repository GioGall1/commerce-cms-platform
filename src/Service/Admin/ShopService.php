<?php
declare(strict_types=1);

namespace App\Service\Admin;


use App\Dto\Requests\Admin\ShopCategoryRemoveRequest;
use App\Dto\Requests\Admin\ShopSaveCategoryRequest;
use App\Dto\Requests\Api\Categories\ApiShopCategoryChangeStatusRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Entity\Category;
use Doctrine\DBAL\Exception;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;


class ShopService
{

    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    )
    {
        $this->entityManager   = $managerRegistry->getManager();
    }


    /**
     * Сохранить категорию
     */
    public function saveCategory(ShopSaveCategoryRequest $request): ActionSuccessResponse
    {
        try {
            if ($request->categoryId) {
                $category = $this->managerRegistry->getRepository(Category::class)->findOneBy(
                    [
                        'id' => $request->categoryId,
                    ]
                );
            } else {
                $category = new Category();
            }


            $category->setIsPublished($request->isPublished);
            $category->setName($request->categoryName);
            $category->setAlias($request->alias);
            $category->setDescription($request->categoryDescription);
            $category->setMetaTitle($request->metaTitle);
            $category->setMetaDescription($request->metaDescription);

            $this->entityManager->persist($category);
            $this->entityManager->flush();

            $response          = new ActionSuccessResponse();
            $response->message = 'Категория успешно сохранена.';
        } catch (Exception) {
            $response        = new ActionFailedResponse();
            $response->error = 'Не удалось сохранить категорию';
        }


        return $response;
    }


    /**
     * Удалить категорию
     */
    public function removeCategory(ShopCategoryRemoveRequest $request): ActionSuccessResponse
    {
        /** @var Category $category */
        $category = $this->managerRegistry->getRepository(Category::class)->findOneBy(
            [
                'id' => $request->categoryId,
            ]
        );

// ToDo: удаление товаров при удалени категории ????

//        $products = $this->managerRegistry->getRepository(Product::class)->findOneBy(
//            [
//                'id' => $request->categoryId,
//            ]
//        );


        // Todo: нужен рефакторинг
        try {
            $this->entityManager->remove($category);
            $this->entityManager->flush();

            $response          = new ActionSuccessResponse();
            $response->status  = true;
            $response->message = 'Категория успешно удалена';
        } catch (Exception) {
            $response         = new ActionFailedResponse();
            $response->status = false;
            $response->error  = 'Ошибка при удалении категории.';
        }

        return $response;
    }


    /**
     * Поменять статус isPublished бренда
     *
     * @param ApiShopCategoryChangeStatusRequest $request
     *
     * @return ActionFailedResponse|ActionSuccessResponse
     */
    public function changeStatusIsActive(ApiShopCategoryChangeStatusRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        $category = $this->entityManager->getRepository(Category::class)->findOneBy([
            'id' => $request->categoryId,
        ]);


        try {
            if (!$category) {
                throw new Exception('Запрошенная категория не найдена');
            }

            $category->setIsPublished($request->newStatus);

            $this->entityManager->persist($category);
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
