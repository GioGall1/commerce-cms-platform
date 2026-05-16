<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Dto\Requests\Admin\DashboardGetMonthlyOrderSumsByStatusRequest;
use App\Entity\Order;
use App\Entity\Post;
use App\Entity\Product;
use App\Entity\Tag;
use App\Form\Admin\Dashboard\DashboardMonthlyOrderSumsByStatusForm;
use App\Service\Admin\DashboardService;
use App\Service\FormErrorsService;
use DateTimeImmutable;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use JsonException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


#[Route('/admin', name: 'admin_dashboard_')]
class AdminDashboardController extends AdminBaseController
{

    private DashboardService $dashboardService;
    private ObjectManager $em;

    public function __construct
    (
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
        DashboardService  $dashboardService,
    )
    {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);
        $this->dashboardService = $dashboardService;

        $this->em = $this->managerRegistry->getManager();
        $this->addTemplateVars(
            [
                'controller_name' => 'AdminPageController',
            ]
        );
    }

    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $qb = $this->managerRegistry->getRepository(Order::class)->createQueryBuilder('p');
        $qb->select('YEAR(p.createdAt) AS year')->groupBy('year')->orderBy('year', 'ASC');
        $orderYears = $qb->getQuery()->getSingleColumnResult();

        if (empty($orderYears)) {
            $orderYears[] = (new DateTimeImmutable('now'))->format('Y');
        }

        $request = new DashboardGetMonthlyOrderSumsByStatusRequest();
        $request->year = (int) (new DateTimeImmutable())->format('Y');
        $request->orderStatus[] = Order::STATUS_DONE;
        $request->orderStatus[]= Order::STATUS_CANCEL;

        $dataResponse = $this->dashboardService->getMonthlyOrderSumsByStatus($request)->data;

        $productAmount   = $this->managerRegistry->getRepository(Product::class)->getAmountProduct();
        $productActive   = $this->managerRegistry->getRepository(Product::class)->getAmountActiveProduct();
        $numProductsAvailableForPurchase   = $this->managerRegistry->getRepository(Product::class)->getNumProductsAvailableForPurchase();
        $numDiscountProductsAvailableForPurchase   = $this->managerRegistry->getRepository(Product::class)->getNumDiscountProductsAvailableForPurchase();
        $productDiscount = $this->managerRegistry->getRepository(Product::class)->getAmountDiscountProduct();


        $productCounters =
            [
                    'productAmount'   => $productAmount,
                    'productActive'   => $productActive,
                    'productDiscount' => $productDiscount,
                    'numProductsAvailableForPurchase' => $numProductsAvailableForPurchase,
                    'numDiscountProductsAvailableForPurchase' => $numDiscountProductsAvailableForPurchase,
            ];

        /** @var Tag[] $numTags */
        $numTags = count($this->managerRegistry->getRepository(Tag::class)->findAll());
        $numActiveTags = $this->em->getRepository(Tag::class)->count(
            [
                'isActive' => true,
            ]
        );

        $numTotalPostsInBlog = $this->em->getRepository(Post::class)->count([
                'isActive' => true,
            ]
        );


        $this->addTemplateVars(
            [
                'amountOfCompletedOrdersPerMonth' => $dataResponse['done'] ?? [],
                'amountOfCanceledOrdersPerMonth'  => $dataResponse['cancel'] ?? [],
                'totalAmoundOrdersPerMonth'       => $dataResponse['total'] ?? [],
                'productCounters'                 => $productCounters,
                'orderYears'                      => $orderYears,
                'numTags'                         => $numTags,
                'numTagIsActive'                  => $numActiveTags,
                'numTotalPostsInBlog'             => $numTotalPostsInBlog,
            ]
        );


        return $this->render('admin/index.html.twig', $this->getTemplateVars());
    }


    /**
     * Вернуть сумму заказов разбитых по месяцам за определенный год
     *
     * @param Request $request
     *
     * @return JsonResponse
     * @throws JsonException
     */
    #[Route('/dashboard/getOrdersSumByMonth', name: 'action_get_orders_sum_by_month')]
    public function getOrdersSumByMonth(Request $request): JsonResponse
    {
        return $this->process(
            $request,
            DashboardService::class,
            'getMonthlyOrderSumsByStatus',
            DashboardMonthlyOrderSumsByStatusForm::class,
        );
    }

}
