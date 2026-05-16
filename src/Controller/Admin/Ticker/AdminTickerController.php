<?php
declare(strict_types=1);

namespace App\Controller\Admin\Ticker;

use App\Controller\Admin\AdminBaseController;
use App\Dto\Response\Api\Tickers\ApiGetTickersResponse;
use App\Dto\Response\Api\Tickers\ApiTickerCommon;
use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Tag;
use App\Entity\Ticker;
use App\Form\Admin\ContentSaveTickerForm;
use App\Form\Admin\ContentTickerRemoveTickerForm;
use App\Form\Admin\Tickers\TickerChangeStatusForm;
use App\Service\Admin\TickerService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use JetBrains\PhpStorm\Pure;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * Контроллер Строк
 */
#[Route('/admin/ticker', name: 'admin_ticker_')]
class AdminTickerController extends AdminBaseController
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
                'controller_name' => 'AdminTickerController',
            ]
        );
    }

    /**
     * Список строк
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $tickers    = $this->managerRegistry->getRepository(Ticker::class)->findAll();

        $this->addTemplateVars(
            [
                'tickers' => $tickers,
            ]
        );

        return $this->render('admin/ticker/list.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница добавления бегущей строки
     *
     *
     */
    #[Route('/add', name: 'add')]
    public function addTicker() : Response
    {
        $tags = $this->managerRegistry->getRepository(Tag::class)->findBy(
            [
                'isActive' => true,
            ]
        );
        $this->addTemplateVars(
            [
                'tags'  => $tags,
            ]
        );
        return $this->render('admin/ticker/add.html.twig', $this->getTemplateVars());
    }


    /**
     * Действие: Удалить бегущую строку
     */
    #[Route('/remove/{tickerId}', name: 'remove')]
    public function removeTicker(int $tickerId, Request $request): Response
    {
        return $this->process(
            $request,
            TickerService::class,
            'removeTicker',
            ContentTickerRemoveTickerForm::class,
        );
    }


    /**
     * Страница редактирования бегущей строки
     *
     *
     */
    #[Route('/edit/{tickerId}', name: 'edit')]
    public function editTicker(int $tickerId): Response
    {
        $tags = $this->managerRegistry->getRepository(Tag::class)->findBy(
            [
                'isActive' => true,
            ]
        );

        $ticker = $this->managerRegistry->getRepository(Ticker::class)->find($tickerId);

        $this->addTemplateVars(
            [
                'tags'   => $tags,
                'ticker' => $ticker,
            ]
        );

        return $this->render('admin/ticker/edit.html.twig', $this->getTemplateVars());
    }

    /**
     * Сохранить бегущую строку
     *
     *
     * @return bool|JsonResponse|Response
     */
    #[Route('/save', name: 'save')]
    public function saveTicker(Request $request): JsonResponse|bool|Response
    {
        return $this->process(
            $request,
            TickerService::class,
            'saveTicker',
            ContentSaveTickerForm::class,
            'admin_ticker_index'
        );
    }


    /**
     * Страница: Список купонов
     */
    #[Route('/api/tickers', name: 'ajax')]
    public function apiGetCoupons(Request $request) : Response
    {
        $qb = $this->entityManager->getRepository(Ticker::class)->createQueryBuilder('t');
        $countFiltered = count($qb->getQuery()->getResult());

        if (!empty($request->get('searchValue'))) {
            $qb->where('t.content LIKE :search')->setParameter('search', '%'.$request->get('searchValue').'%');
        }
        $apiGetTickersResponse = new ApiGetTickersResponse();

        $paginator = new \App\Utils\Paginator($qb);
        $apiGetTickersResponse->data = [];
        $apiGetTickersResponse->recordsTotal =  $this->entityManager->getRepository(Ticker::class)->count([]);
        $apiGetTickersResponse->recordsFiltered = $countFiltered;

        $page = ($request->get('start') / $request->get('length')) + 1;
        /** @var Ticker $ticker */
        foreach ($paginator->pagination($page)->getResult() as $ticker) {
            unset($apiTickerCommon);

            $apiTickerCommon = new ApiTickerCommon();
            $apiTickerCommon->id = $ticker->getId();
            $apiTickerCommon->content = $ticker->getContent();
            $apiTickerCommon->isPublished = $ticker->getIsPublished();
            $apiTickerCommon->timeOfAction = $ticker->getTimeOfAction();


            $apiGetTickersResponse->data[] = $apiTickerCommon;
        }
        return $this->json($apiGetTickersResponse);
    }


    /**
     * Действие: Поменять статус купона
     */
    #[Route('/api/ticker/change-status', name: 'change_status')]
    public function apiChangeCouponStatus(Request $request): Response
    {
        return $this->process(
            $request,
            TickerService::class,
            'changeStatusIsActive',
            TickerChangeStatusForm::class,
        );
    }
}
