<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Dto\Response\Api\Marketing\Coupons\ApiCouponCommon;
use App\Dto\Response\Api\Marketing\Coupons\ApiGetCouponsResponse;
use App\Entity\Coupon;
use App\Entity\Subscriber;
use App\Form\Admin\ContentCouponRemoveCouponForm;
use App\Form\Admin\ContentCouponSaveCouponForm;
use App\Form\Admin\Marketing\Coupons\ShopMarketingCouponChangeStatusForm;
use App\Form\Admin\SubscriberRemoveForm;
use App\Form\Admin\Subscribers\SubscriberEmailAddForm;
use App\Service\Admin\CouponService;
use App\Service\FormErrorsService;
use App\Service\SubscriberService;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер: Инструменты маркетинга
 */
#[Route('/admin/marketing', name: 'admin_marketing_')]
class AdminMarketingController extends AdminBaseController
{
    private ObjectManager $entityManager;

    public function __construct
    (
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
    )
    {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);
        $this->entityManager = $this->managerRegistry->getManager();

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminMarketingController',
            ]
        );
    }

    /**
     * Страница: Список купонов
     */
    #[Route('/', name: 'index')]
    public function marketingIndex(): Response
    {
        return $this->render('admin/marketing/index.html.twig', $this->getTemplateVars());
    }

    /**
     * Страница: Список купонов
     */
    #[Route('/coupons', name: 'coupons')]
    public function couponList(): Response
    {
        $coupons = $this->managerRegistry->getRepository(Coupon::class)->findAll();

        $this->addTemplateVars(
            [
                'coupons' => $coupons,
            ]
        );

        return $this->render('admin/marketing/coupons/coupons_list.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Добавление купона
     */
    #[Route('/coupons/add', name: 'coupons_add')]
    public function addCoupons() : Response
    {
        return $this->render('admin/marketing/coupons/add_coupon.html.twig', $this->getTemplateVars());
    }


    /**
     * Действие: Удалить купон
     */
    #[Route('/coupons/remove/{couponId}', name: 'remove')]
    public function removeCoupon(int $couponId, Request $request): Response
    {
        return $this->process(
            $request,
            CouponService::class,
            'removeCoupon',
            ContentCouponRemoveCouponForm::class,
        );

    }


    /**
     * Страница: Редактирование купона
     *
     *
     */
    #[Route('/coupons/edit/{couponId}', name: 'edit')]
    public function editCoupon(int $couponId): Response
    {
        // todo: редактирование купона

        $coupon = $this->managerRegistry->getRepository(Coupon::class)->findOneBy(
            [
                'id' => $couponId,
            ]
        );
        $this->addTemplateVars(
            [
                'coupon' => $coupon
            ]
        );

        return $this->render('admin/marketing/coupons/edit_coupon.html.twig', $this->getTemplateVars());
    }


    /**
     * Сохранить Купон
     *
     *
     * @param Request $request
     *
     * @return bool|JsonResponse|Response
     * @throws \JsonException
     */
    #[Route('/save', name: 'save')]
    public function saveСoupon(Request $request): JsonResponse|bool|Response
    {
        return $this->process(
            $request,
            CouponService::class,
            'saveCoupon',
            ContentCouponSaveCouponForm::class,
        );
    }


    /**
     * Страница: Список подписчиков
     */
    #[Route('/subscribers', name: 'subscribers')]
    public function subscribers(): Response
    {
        $subscribers = $this->managerRegistry->getRepository(Subscriber::class)->findBy(
            [],
            ['createdAt' => 'DESC']
        );

        $this->addTemplateVars(
            [
                'subscribers' => $subscribers,
            ]
        );

        return $this->render('admin/marketing/subscribers/index.html.twig', $this->getTemplateVars());
    }

    /**
     * Страница: Редактирование покупателя
     *
     *
     */
    #[Route('/subscribers/add', name: 'subscriber_add')]
    public function addSubscriber(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            return $this->process(
                $request,
                SubscriberService::class,
                'addSubscriber',
                SubscriberEmailAddForm::class,
            );
        }

        return $this->render('admin/marketing/subscribers/add.html.twig', $this->getTemplateVars());
    }

    /**
     * Сохранить страницу
     *
     *
     * @return bool|JsonResponse|Response
     */
    #[Route('/subscribers/save', name: 'subscriber_save')]
    public function actionSaveSubscriber(Request $request): JsonResponse|bool|Response
    {
        return $this->process(
            $request,
            SubscriberService::class,
            'addSubscriber',
            SubscriberEmailAddForm::class,
        );
    }

    /**
     * Сохранить страницу
     *
     *
     * @return bool|JsonResponse|Response
     */
    #[Route('/subscribers/download', name: 'subscriber_download')]
    public function actionDownloadSubscribers() : JsonResponse|bool|Response
    {
        /** @var Subscriber[] $subscribers */
        $subscribers = $this->managerRegistry->getRepository(Subscriber::class)->findAll();
        $subscribers_array = [];
        foreach ($subscribers as $subscriber) {
            $subscribers_array[] = [
                'email' => $subscriber->getEmail(),
//                'active' => $subscriber->isActive(),
//                'email confirmed' => $subscriber->isEmailConfirmed(),
            ];
        }
        $spreadsheet = new Spreadsheet();
        $activeWorksheet = $spreadsheet->getActiveSheet();
        $activeWorksheet->fromArray($subscribers_array);
        $writer = new Csv($spreadsheet);
        try {
            $writer->save('download/subscribers.csv');


        } catch (\Exception $e) {
            var_dump($e->getMessage());
            exit();
        }
        return $this->file('download/subscribers.csv');
    }

    /**
     * Страница: Редактирование покупателя
     *
     *
     */
    #[Route('/subscribers/edit/{subscriberId}', name: 'subscriber_edit')]
    public function editSubscriber(int $subscriberId, Request $request): Response
    {
        if ($request->isMethod('POST')) {
            return $this->process(
                $request,
                SubscriberService::class,
                'editSubscriber',
                SubscriberEmailAddForm::class,
            );
        }

        $subscriber = $this->managerRegistry->getRepository(Subscriber::class)->findOneBy(
            [
                'id' => $subscriberId,
            ]
        );

        $this->addTemplateVars(
            [
                'subscriber' => $subscriber,
            ]
        );

        return $this->render('admin/marketing/subscribers/edit.html.twig', $this->getTemplateVars());
    }

    /**
     * Действие: Удалить подписчика
     *
     *
     */
    #[Route('/remove/{subscriberId}', name: 'subscriber_remove')]
    public function removeSubscriber(Request $request): Response
    {
        return $this->process(
            $request,
            SubscriberService::class,
            'removeSubscriber',
            SubscriberRemoveForm::class,
        );
    }

    /**
     * Страница: Список купонов
     */
    #[Route('/api/marketing/coupons', name: 'coupons_ajax')]
    public function apiGetCoupons(Request $request) : Response
    {
        $qb = $this->entityManager->getRepository(Coupon::class)->createQueryBuilder('c');
        $countFiltered = count($qb->getQuery()->getResult());

        if (!empty($request->get('searchValue'))) {
            $qb->where('c.code LIKE :search')->setParameter('search', '%'.$request->get('searchValue').'%');
        }
        $apiGetCouponsResponse = new ApiGetCouponsResponse();

        $paginator = new \App\Utils\Paginator($qb);
        $apiGetCouponsResponse->data = [];
        $apiGetCouponsResponse->recordsTotal =  $this->entityManager->getRepository(Coupon::class)->count([]);
        $apiGetCouponsResponse->recordsFiltered = $countFiltered;

        $page = ($request->get('start') / $request->get('length')) + 1;
        /** @var Coupon $coupon */
        foreach ($paginator->pagination($page)->getResult() as $coupon) {
            unset($apiCouponCommon);

            $apiCouponCommon = new ApiCouponCommon();
            $apiCouponCommon->id = $coupon->getId();
            $apiCouponCommon->code = $coupon->getCode();
            $apiCouponCommon->isActive = $coupon->getIsActive();
            $apiCouponCommon->discountAmount = $coupon->getDiscountAmountFormatted();
            $apiCouponCommon->timeOfAction = $coupon->getTimeOfActionString();


            $apiGetCouponsResponse->data[] = $apiCouponCommon;
        }
        return $this->json($apiGetCouponsResponse);
    }



    /**
     * Действие: Поменять статус купона
     */
    #[Route('/api/marketing/coupon/change-status', name: 'coupons_change_status')]
    public function apiChangeCouponStatus(Request $request): Response
    {
        return $this->process(
            $request,
            CouponService::class,
            'changeStatusIsActive',
            ShopMarketingCouponChangeStatusForm::class,
        );
    }
}
