<?php
declare(strict_types=1);

namespace App\Service\Admin;

use App\Dto\Requests\Admin\ShopProductChangeStatusRequest;
use App\Dto\Requests\Admin\ShopProductFilterRequest;
use App\Dto\Requests\Admin\ShopSaveProductPropertyRequest;
use App\Dto\Requests\Admin\ShopSaveProductRequest;
use App\Dto\Requests\Admin\ShopProductRemoveRequest;
use App\Dto\Requests\SearchProductsByTitleOrSkuRequest;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Dto\Response\Admin\ShopProductsFilteredDataItem;
use App\Dto\Response\Admin\ShopProductsFilteredResponse;
use App\Dto\Response\SearchProductsByTitleOrSkuResponse;
use App\Dto\Response\Site\ProductFilterResponse;
use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Product;
use App\Entity\ProductImage;
use App\Entity\ProductProperty;
use App\Entity\ProductPropertyValue;
use App\Entity\Tag;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Exception;

/**
 * Сервис для методов API Product
 */
class ProductService
{

    private readonly ObjectManager $entityManager;

    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    )
    {
        $this->entityManager   = $managerRegistry->getManager();
    }


    /**
     * Удаление товара
     *
     *
     */
    public function removeProduct(ShopProductRemoveRequest $request): ActionSuccessResponse
    {
        try {
            /** @var Product $product */
            $product = $this->managerRegistry->getRepository(Product::class)->findOneBy(
                [
                    'id' => $request->productId,
                ]
            );

            if (!$product) {
                throw new Exception('Запрошенный товар не найден');
            }

            $product->setIsDeleted(true);
            $this->entityManager->persist($product);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->status  = true;
            $response->message = 'Товар успешно удален';
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->status  = false;
            $response->message = 'Ошибка при удалении товара: '.$e->getMessage();
            $response->error   = $e->getMessage();
        }

        return $response;
    }


    /**
     * Сохранение товара
     *
     * @throws Exception
     */
    public function saveProduct(ShopSaveProductRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        try {
            if ($request->productId) {
                $product = $this->managerRegistry->getRepository(Product::class)->findOneBy(
                    [
                        'id' => $request->productId,
                    ]
                );
            } else {
                $product = new Product();
            }

            $brand = $this->managerRegistry->getRepository(Brand::class)->findOneBy(
                [
                    'id' => $request->brandId,
                ]
            );

            if (empty($brand)) {
                throw new Exception('Не указан бренд');
            }

            $category = $this->managerRegistry->getRepository(Category::class)->findOneBy(
                [
                    'id' => $request->categoryId,
                ]
            );

            if (empty($category)) {
                throw new Exception('Не выбрана категория');
            }

            $product->setName($request->productName);
            $product->setAlias($request->alias);
            $product->setIsActive($request->isActive);
            $product->setAvailableForPurchase($request->availableForPurchase);

            $product->setDiscountedPrice($request->discountedPrice ?? null);
            $product->setPrice($request->price);
            $product->setBrand($brand);
            $product->setSku($request->sku);
            $product->setCategory($category);
            $product->setDescription($request->description);
            $product->setEffect($request->effect);
            $product->setComposition($request->composition);
            $product->setMethodOfApplying($request->methodOfApplying);
            $product->setTexture($request->texture);
            $product->setResult($request->result);
            $product->setDiscountPercent($request->discountPercent);
            $product->setIsDeleted(false);

            // Сначала удалим все теги у товара, чтобы добавить новые
            $product->getTags()->clear();


            // Добавим актуальные теги
            foreach ($request->tags as $tag) {
                $tag = $this->managerRegistry->getRepository(Tag::class)->findOneBy(
                    [
                        'id' => $tag,
                    ]
                );

                $product->addTag($tag);
            }

            // Удаляем свойства
            $product->getProductPropertyValues()->clear();
            // Добавляем свойства todo: рефакторинг нужен и тут
            foreach ($request->product_properties as $productPropertyKey => $productPropertyValue) {
                $productProperty = $this->managerRegistry->getRepository(ProductProperty::class)->findOneBy(
                    [
                        'id' => $productPropertyKey,
                    ]
                );

                if (!empty($productProperty)) {
                    $productPropertyValueEntity = new ProductPropertyValue();
                    $productPropertyValueEntity->setProduct($product);
                    $productPropertyValueEntity->setProductProperty($productProperty);
                    $productPropertyValueEntity->setValue($productPropertyValue ?? '');

                    $product->addProductPropertyValue($productPropertyValueEntity);
                }
            }

            // todo: рефакторинг
            foreach ($product->getProductImages() as $productImage) {
                $this->entityManager->remove($productImage);
                $this->entityManager->flush();
            }


            if (!empty($request->productImage1)) {
                $image1 = new ProductImage();
                $image1->setName($request->productImage1);
                $product->addProductImage($image1);
            };
            if (!empty($request->productImage2)) {
                $image2 = new ProductImage();
                $image2->setName($request->productImage2);
                $product->addProductImage($image2);
            }
            if (!empty($request->productImage3)) {
                $image3 = new ProductImage();
                $image3->setName($request->productImage3);
                $product->addProductImage($image3);
            }

            $this->entityManager->persist($product);
            $this->entityManager->flush();

            $response          = new ActionSuccessResponse();
            $response->message = 'Товар успешно сохранён.';
        } catch (Exception $e) {
            $response          = new ActionFailedResponse();
            $response->message = 'Не удалось сохранить товар.';
            $response->error   = $e->getMessage();
            var_dump($response);

            dump($e);
            exit();
        }

        return $response;
    }

    /**
     * Сохранить свойство продукта
     *
     *
     */
    public function saveProductProperty(ShopSaveProductPropertyRequest $request): ActionSuccessResponse|ActionFailedResponse
    {
        try {
            if (!empty($request->productPropertyId)) {
                /** @var ProductProperty $productProperty */
                $productProperty = $this->managerRegistry->getRepository(ProductProperty::class)->findOneBy(
                    [
                        'id' => $request->productPropertyId,
                    ]
                );

                $productProperty->getAvailableForCategories()->clear();
            } else {
                $productProperty = new ProductProperty();
            }


            $productProperty->setName($request->name);
            $productProperty->setIsActive($request->isActive);

            foreach ($request->categoryIds as $categoryId) {
                /** @var Category $category */
                $category = $this->managerRegistry->getRepository(Category::class)->findOneBy(
                    [
                        'id' => $categoryId,
                    ]
                );

                $productProperty->addAvailableForCategory($category);
            }

            $response = new ActionSuccessResponse();
            try {
                $this->entityManager->persist($productProperty);
                $this->entityManager->flush();
            } catch (Exception $e) {
                $response->message = $e->getMessage();
                $response->status  = false;
            }

            $response          = new ActionSuccessResponse();
            $response->message = 'Свойство товара успешно сохранено.';
        } catch (Exception $e) {
            $response          = new ActionFailedResponse();
            $response->message = 'Не удалось сохранить свойство товара.';
            $response->error   = $e->getMessage();
        }

        return $response;
    }


    /**
     * Поиск активных товаров по имени или артикулу
     *
     *
     */
    public function searchProductsByTitleOrSku(SearchProductsByTitleOrSkuRequest $request): SearchProductsByTitleOrSkuResponse
    {
        $qb = $this->managerRegistry->getRepository(Product::class)->createQueryBuilder('p');
        $qb->andWhere('p.name LIKE :search OR p.sku LIKE :search')
           ->andWhere('p.isActive = 1')
           ->setParameter('search', '%'.$request->search.'%');

        if(!empty($request->limit)) {
            $qb->setMaxResults($request->limit);
        }

        $response = new SearchProductsByTitleOrSkuResponse();
        $response->productsList = $qb->getQuery()->getArrayResult();

        return $response;
    }


    /**
     * Поменять статус товара
     *
     * @param ShopProductChangeStatusRequest $request
     *
     * @return ActionFailedResponse|ActionSuccessResponse
     */
    public function changeStatusIsActive(ShopProductChangeStatusRequest $request): ActionFailedResponse|ActionSuccessResponse
    {
        $product = $this->entityManager->getRepository(Product::class)->findOneBy([
            'id' => $request->productId,
        ]);


        try {
            if (!$product) {
                throw new Exception('Запрошенный товар не найден');
            }

            $product->setIsActive($request->newStatus);

            $this->entityManager->persist($product);
            $this->entityManager->flush();

            $response = new ActionSuccessResponse();
            $response->message = 'Статус товара изменен';
        } catch (Exception $e) {
            $response = new ActionFailedResponse();
            $response->message = 'Не удалось поменять статус активности товара';
        }

        return $response;
    }

    /**
     * Вернуть товары согласно фильтру
     *
     * @param ShopProductFilterRequest $request
     *
     * @return ShopProductsFilteredResponse
     * @throws Exception
     */
    public function filter(ShopProductFilterRequest $request): ShopProductsFilteredResponse
    {
        if (empty($request->numberProductsPerPage)) {
            $request->numberProductsPerPage = 12;
        }

        $qb = $this->managerRegistry->getRepository(Product::class)->createQueryBuilder('p');
        $qb->leftJoin('p.brand', 'b')->andWhere('p.isDeleted = 0');

        if (!empty($request->searchValue)) {
            $qb->where('p.name LIKE :search')->setParameter('search', '%'.$request->searchValue.'%');
            $qb->orWhere('p.sku LIKE :search')->setParameter('search', '%'.$request->searchValue.'%');
        } else {
            if (!empty($request->priceFrom)) {
                $qb->andWhere('p.price > :priceFrom')->setParameter(':priceFrom', $request->priceFrom);
            }

            if (!empty($request->priceTo)) {
                $qb->andWhere('p.price < :priceTo')->setParameter(':priceTo', $request->priceTo);
            }


            if (!empty($request->categories)) {
                $qb->leftJoin('p.category', 'c');
                $qb->andWhere('p.category IN (:categoryIds)')
                   ->setParameter('categoryIds', $request->categories);
            }

            if (!empty($request->tags)) {
                $qb->leftJoin('p.Tags', 't')
                   ->andWhere('t.id IN (:tagIds)')
                   ->setParameter('tagIds', $request->tags);
            }

            if (!empty($request->brands)) {
                $qb
                    ->andWhere('p.brand IN (:brandIds)')
                    ->setParameter('brandIds', $request->brands);
            }
        }

        $qb->orderBy('p.createdAt', $request->orderBy);

        $productFilterResponse = new ProductFilterResponse();
        $paginator = new \App\Utils\Paginator($qb);

        $countFiltered = count($qb->getQuery()->getResult());

        $request->page = ($request->start / $request->length) + 1;
        if ($request->exportAll) {
            $productFilterResponse->products = $qb->getQuery()->getResult();
        }  else {
            $productFilterResponse->products = $paginator->pagination($request->page)->getResult();
        }


        $shopProductsFilteredResponse = new ShopProductsFilteredResponse();
        $shopProductsFilteredResponse->recordsTotal = $this->entityManager->getRepository(Product::class)->count(['isDeleted' => false]);
        $shopProductsFilteredResponse->recordsFiltered = $countFiltered;
        $shopProductsFilteredResponse->data = [];

        /** @var Product $product */
        foreach ($productFilterResponse->products as $product) {
            unset($shopProductsFilteredDataItem);
            $shopProductsFilteredDataItem = new ShopProductsFilteredDataItem();
            $shopProductsFilteredDataItem->id = $product->getId();
            $shopProductsFilteredDataItem->sku = $product->getSku();
            $shopProductsFilteredDataItem->alias = $product->getAlias();

            if (!$product->getProductImages()->isEmpty()) {
                $shopProductsFilteredDataItem->photo = $product->getProductImages()->first()->getName();
            } else {
                $shopProductsFilteredDataItem->photo = 'default';
            }

            $shopProductsFilteredDataItem->name = $product->getName();
            $shopProductsFilteredDataItem->brand = [
                'id' => $product->getBrand()->getId(),
                'name' => $product->getBrand()->getName(),
            ];
            $shopProductsFilteredDataItem->stock = $product->getAvailableInStock();
            $shopProductsFilteredDataItem->price = $product->getCurrentPrice();
            $shopProductsFilteredDataItem->category = $product->getCategory()->getName();
            $shopProductsFilteredDataItem->isActive = $product->isActive();
            $shopProductsFilteredDataItem->action = 'test';
            $shopProductsFilteredDataItem->test = 'test';


            foreach ($product->getTags() as $tag) {
                $shopProductsFilteredDataItem->tags[] = [
                    'name' => $tag->getName(),
                    'alias' => $tag->getAlias(),
                    'id' => $tag->getId(),
                ];
            }


            $shopProductsFilteredResponse->data[] = $shopProductsFilteredDataItem;
        }

        return $shopProductsFilteredResponse;

    }


}
