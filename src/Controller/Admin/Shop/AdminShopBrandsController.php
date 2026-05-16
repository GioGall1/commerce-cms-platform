<?php
declare(strict_types=1);

namespace App\Controller\Admin\Shop;

use App\Controller\Admin\AdminBaseController;
use App\Dto\Requests\Admin\Brands\ShopBrandLoadLogoRequest;
use App\Dto\Response\Api\ApiBrandCommon;
use App\Dto\Response\Api\ApiGetBrandsResponse;
use App\Entity\Brand;
use App\Entity\Tag;
use App\Form\Admin\Brands\ShopBrandChangeStatusForm;
use App\Form\Admin\ShopAddBrandForm;
use App\Form\Admin\ShopBrandLoadLogoForm;
use App\Service\BrandService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Throwable;
use Vich\UploaderBundle\FileAbstraction\ReplacingFile;

/**
 * Контроллер брендов
 */
#[Route('/admin/shop/brands', name: 'admin_shop_brands_')]
class AdminShopBrandsController extends AdminBaseController
{
    private BrandService $brandService;
    private ObjectManager $entityManager;

    public function __construct
    (
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
        BrandService      $brandService,
    ) {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);

        $this->brandService  = $brandService;
        $this->entityManager = $this->managerRegistry->getManager();

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminShopBrandsController',
            ]
        );
    }

    /**
     * Список брендов
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('admin/shop/brands/list.html.twig', $this->getTemplateVars());
    }


    /**
     * Список брендов
     */
    #[Route('/api/brands', name: 'ajax')]
    public function apiGetBrands(Request $request): Response
    {
        $qb = $this->entityManager->getRepository(Brand::class)->createQueryBuilder('b');
        $countFiltered = count($qb->getQuery()->getResult());

        if (!empty($request->get('searchValue'))) {
            $qb->where('b.name LIKE :search')->setParameter('search', '%'.$request->get('searchValue').'%');
        }
        $apiGetBrandsResponse = new ApiGetBrandsResponse();

        $paginator = new \App\Utils\Paginator($qb);
        $apiGetBrandsResponse->data = [];
        $apiGetBrandsResponse->recordsTotal =  $this->entityManager->getRepository(Brand::class)->count([]);
        $apiGetBrandsResponse->recordsFiltered = $countFiltered;

        $page = ($request->get('start') / $request->get('length')) + 1;
        /** @var Brand $brand */
        foreach ($paginator->pagination($page)->getResult() as $brand) {
            unset($apiBrandCommon);

            $apiBrandCommon = new ApiBrandCommon();
            $apiBrandCommon->id = $brand->getId();
            $apiBrandCommon->name = $brand->getName();
            $apiBrandCommon->logo = $brand->getLogo();
            $apiBrandCommon->isPublished = $brand->getIsPublished();
            $apiBrandCommon->alias = $brand->getAlias();


            $apiGetBrandsResponse->data[] = $apiBrandCommon;
        }
        return $this->json($apiGetBrandsResponse);
    }


    /**
     * Страница: Добавление бренда
     */
    #[Route('/add', name: 'add')]
    public function addBrand() : Response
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

        return $this->render('admin/shop/brands/add.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Редактирование бренда
     */
    #[Route('/edit/{brandId}', name: 'edit')]
    public function editBrand(int $brandId): Response
    {
        $brand = $this->managerRegistry->getRepository(Brand::class)->findOneBy(
            [
                'id' => $brandId,
            ]
        );

        $tags = $this->managerRegistry->getRepository(Tag::class)->findBy(
            [
                'isActive' => true,
            ]
        );

        $this->addTemplateVars(
            [
                'brand' => $brand,
                'tags' => $tags,
            ]
        );


        return $this->render('admin/shop/brands/edit.html.twig', $this->getTemplateVars());
    }


    /**
     * Действие: Удалить бренд
     */
    #[Route('/remove/{brandId}', name: 'remove')]
    public function removeBrand(int $brandId): Response
    {
        $removeBrandResponse = $this->brandService->removeBrand($brandId);

        if ($removeBrandResponse) {
            $this->addFlash(
                'success',
                'Запись с id '. $brandId .' удалена!'
            );
        } else {
            $this->addFlash(
                'danger',
                'Ошибка! Запись с id '. $brandId .' не удалось удалить.'
            );
        }

        return $this->redirectToRoute('admin_shop_brands_index');
    }


    /**
     * Действие: Сохранение бренда
     *
     *
     * @param Request $request
     *
     * @return bool|JsonResponse|Response
     * @throws \JsonException
     */
    #[Route('/save', name: 'save')]
    public function saveBrand(Request $request): JsonResponse|bool|Response
    {
        return $this->process(
            $request,
            BrandService::class,
            'saveBrand',
            ShopAddBrandForm::class,
        );
    }


    /**
     * Загрузка логотипа бренда
     *
     * @param Request          $request
     * @param SluggerInterface $slugger
     *
     * @return JsonResponse
     */
    #[Route('/upload/logo', name: 'upload_logo')]
    public function actionUploadLogo(Request $request, SluggerInterface $slugger): JsonResponse
    {
        if ($request->isXmlHttpRequest() && $request->files->has('logo')) {
            /** @var File $file */
            $file = $request->files->get('logo');

            $brandLoadLogoRequest = new ShopBrandLoadLogoRequest();
            $brandLoadLogoRequest->logo = $file;
            $brandLoadLogoRequest->brandId = (int) $request->get('brandId',0);

            // Создание формы
            $form = $this->createForm(ShopBrandLoadLogoForm::class, null, [
                'csrf_protection' => false,
                'allow_file_upload' => true,
            ]);

            // Использование результирующего массива с формой
            $form->submit(['logo' => $file]);

            if ($form->isSubmitted() && $form->isValid())
            {
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                // this is needed to safely include the file name as part of the URL
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$file->guessExtension();

                // Перемещаем файл с новым именем в нужную директорию
                $filesystem = new Filesystem();
                $filesystem->rename($file->getPath().DIRECTORY_SEPARATOR.$file->getFilename(), $file->getPath().DIRECTORY_SEPARATOR.$newFilename);

                $brand = $this->entityManager->getRepository(Brand::class)->findOneBy(
                        [
                            'id' => $brandLoadLogoRequest->brandId,
                        ]
                    );

                if ($brand) {
                    try {
                        $newFile = new ReplacingFile($file->getPath().DIRECTORY_SEPARATOR.$newFilename);
                        $brand->setImageFile($newFile);

                        $this->entityManager->persist($brand);
                        $this->entityManager->flush();

                        return new JsonResponse(['success' => true, 'filename' => $newFilename]);
                    } catch (Throwable $e) {
                        dump($e);
                        exit();
                    }
                }
            } else {
                // Форма не валидна
                $errors = $form->getErrors(true);
                dump($errors->current());

                // Получение ошибок формы
                $errors = $form->getErrors(true);

                // Перебор ошибок и вывод информации
                // todo: выводить все ошибки
                return new JsonResponse(['errors' =>  ' - ' .$errors->current()->getMessage()], 400);
            }
        }

        return new JsonResponse(['error' => 'Invalid request'], 400);
    }


    /**
     * Загрузка логотипа бренда
     *
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    #[Route('/logo/remove', name: 'logo_remove')]
    public function actionRemoveLogo(Request $request): JsonResponse
    {
        $brandId = (int) $request->get('brandId');

        $brand = $this->entityManager->getRepository(Brand::class)->findOneBy(
            [
                'id' => $brandId,
            ]
        );


        if ($brand) {
            $logo = $brand->getImageFile();
            if (!empty($logo)) {
                $pathLogo = $logo->getPath().DIRECTORY_SEPARATOR.$logo->getFilename();

                try {
                    $filesystem = new Filesystem();

                    // Проверка существования файла
                    if ($filesystem->exists($pathLogo)) {
                        // Удаление файла
                        $filesystem->remove($pathLogo);
                    }

                    $brand->setImageFile(null);
                    $brand->setLogo(null);
                    $brand->setLogo(null);

                    $this->entityManager->persist($brand);
                    $this->entityManager->flush();
                } catch (Throwable $e) {

                    return new JsonResponse(['errors' => $e->getMessage()], 400);
                }
            }

            return new JsonResponse(['success' => true, 'action' => 'brand.logo.remove']);
        }

        return new JsonResponse(['error' => 'Invalid request'], 400);
    }


    /**
     * Действие: Поменять статус
     */
    #[Route('/change-status', name: 'change_status')]
    public function changeStatus(Request $request): Response
    {
        return $this->process(
            $request,
            BrandService::class,
            'changeStatusIsActive',
            ShopBrandChangeStatusForm::class,
        );
    }
}
