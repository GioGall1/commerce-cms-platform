<?php
declare(strict_types=1);

namespace App\Controller\Admin;


use App\Dto\Requests\Admin\CustomBlockSaveRequest;
use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Order;
use App\Service\Admin\BlogService;
use App\Service\Admin\CouponService;
use App\Service\Admin\CustomBlockService;
use App\Service\Admin\DashboardService;
use App\Service\Admin\OrderService;
use App\Service\Admin\PageService;
use App\Service\Admin\ProductService;
use App\Service\Admin\ShopService;
use App\Service\Admin\SliderService;
use App\Service\Admin\TagService;
use App\Service\Admin\TickerService;
use App\Service\BrandService;
use App\Service\FormErrorsService;
use App\Service\GiftInOrderPromotionService;
use App\Service\SubscriberService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Базовый контроллер админки
 * Является родительским для всех контроллеров админки
 */
class AdminBaseController extends AbstractController
{
    /** @var array Переменные шаблона */
    protected array $templateVars = [];


    public function __construct(
        protected FormErrorsService $formErrorsService,
        protected ManagerRegistry $managerRegistry,
        private readonly RequestStack $requestStack
    ) {
        $brands     = $this->managerRegistry->getRepository(Brand::class)->findAll();
        $categories = $this->managerRegistry->getRepository(Category::class)->findAll();

        // todo: вынести в отдельный сервис (StatService?)
        $qb = $this->managerRegistry->getRepository(Order::class)->createQueryBuilder('o');
        $qb->select("COUNT(o.status) as cnt_status, o.status as status")
           ->groupBy("status");

        $result = $qb->getQuery()->getResult();
        $ordersCount = [];
        foreach (Order::STATUSES as $statusKey => $statusValue)
        {
            $ordersCount[$statusKey] = 0;
        }
        $ordersCount['total'] = 0;

        foreach ($result as $r) {
            $ordersCount[$r['status']] = $r['cnt_status'];
            $ordersCount['total'] = $ordersCount['total'] + $r['cnt_status'];
        }

        $this->addTemplateVars(
            [
                'brands'     => $brands,
                'categories' => $categories,
                'ordersCount' => $ordersCount,
                'isAjaxRequest' => $this->requestStack->getCurrentRequest()->isXmlHttpRequest()
            ]
        );
    }



    /**
     * Подписка на сервисы, находящиеся вне контроллера.
     * @return array
     */
    public static function getSubscribedServices(): array
    {
        // @todo: отрефакторить, чтобы автоматически подключать сервисы
        return array_merge(parent::getSubscribedServices(), [
            ShopService::class        => ShopService::class,
            PageService::class        => PageService::class,
            ProductService::class     => ProductService::class,
            BlogService::class        => BlogService::class,
            TagService::class         => TagService::class,
            OrderService::class       => OrderService::class,
            SliderService::class      => SliderService::class,
            TickerService::class      => TickerService::class,
            CouponService::class      => CouponService::class,
            CustomBlockService::class => CustomBlockService::class,
            GiftInOrderPromotionService::class => GiftInOrderPromotionService::class,
            SubscriberService::class  => SubscriberService::class,
            DashboardService::class   => DashboardService::class,
            BrandService::class       => BrandService::class,
        ]);
    }

    /**
     * Обработка запроса
     *
     * @param Request     $request
     * @param string      $serviceClassName  Имя класса обрабатывающего сервиса
     * @param string      $serviceMethodName Метод класса обрабатывающего сервиса
     * @param string      $requestFormClass  Имя класса формы для сущности запроса
     * @param string|null $rederictToRoute   Название роута, на который нужно переадресовать после выполнения операции
     *
     * @return Response|JsonResponse|bool
     * @throws \JsonException
     */
    protected function process(
        Request $request,
        string  $serviceClassName,
        string  $serviceMethodName,
        string  $requestFormClass,
        ?string $rederictToRoute = null,
    ): Response|JsonResponse|bool
    {
        $requestId = $request->headers->get('x-request-id') ?? '0';

        $getParameters   = $request->query->all();
        $routeParameters = (array) $request->attributes->get('_route_params');

        if (!$request->isXMLHttpRequest()) {
            parse_str($request->getContent(), $postParameters);
        } else {
            $postParameters = [];
            if (!empty($request->getContent())) {

                try {
                    $postParameters = (array) json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
                } catch (Throwable $e) {
                    parse_str($request->getContent(), $postParameters);
                }

            }

        }

        $requestParameters = array_merge($getParameters, $postParameters, $routeParameters);

        try {
            $form = $this->createForm($requestFormClass, null, [
                'allow_extra_fields' => true,
            ]);
            $form->handleRequest($request);
            $form->submit($requestParameters);

            /**
             * @ToDo: @see ContactsController->subscribe()
             */
            if ($form->isSubmitted() && $form->isValid()) {
                $requestEntity = $form->getData();

                // Сервис должен быть прописан в self::getSubscribedServices()
                $service  = $this->container->get($serviceClassName);
                $response = $service->$serviceMethodName($requestEntity);


                if (!empty($rederictToRoute)) {
                    return $this->redirectToRoute($rederictToRoute);
                }

                return $this->json($response);
            } else {
                // если запрос не прошел валидацию, возвращаем ошибку
                $formErrors = $this->formErrorsService->getErrorsFromForm($form);

                return $this->json(
                    [
                        'message'     => 'Проверьте правильность введенных данных.',
                        'errorSchema' => '$formErrors->errorSchema',
                    ],
                    Response::HTTP_BAD_REQUEST
                );
            }
        }
//        catch (ForbiddenException $e) {
//            return $this->json(['message' => $e->getMessage()], Response::HTTP_FORBIDDEN);
//        }
//        catch (UserException $e) {
//            return $this->json(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
//        }
        catch (Throwable $e) {
            dump($e);
            exit();
            # $message = 'Произошла внутренняя ошибка. Request ID: '.$e->getMessage().'' . $requestId;
            $message = 'Error: ' . $e->getMessage() . ' - ' . $e->getFile() . ' - '.$e->getLine();
            return $this->json(['message' => $message], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Добавить переменные в шаблон
     *
     *
     * @return array Возвращает массив всех переменных для передачи в шаблон
     */
    protected function addTemplateVars(array $templateVars): array
    {
        $this->templateVars = array_merge($this->templateVars, $templateVars);

        return $this->templateVars;
    }

    /**
     * Вернуть переменные шаблона
     */
    protected function getTemplateVars(): array
    {
        return $this->templateVars;
    }
}
