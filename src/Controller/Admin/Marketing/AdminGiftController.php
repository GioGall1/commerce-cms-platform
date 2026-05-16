<?php
declare(strict_types=1);

namespace App\Controller\Admin\Marketing;

use App\Controller\Admin\AdminBaseController;
use App\Entity\GiftInOrder;
use App\Form\Admin\GiftInOrderPromotionRemoveForm;
use App\Form\Admin\GiftInOrderPromotionSaveForm;
use App\Form\SearchProductsByNameOrSkuForm;
use App\Service\Admin\ProductService;
use App\Service\FormErrorsService;
use App\Service\GiftInOrderPromotionService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер маркетинговой акции "Подарок при заказе"
 */
#[Route('/admin/marketing/gift', name: 'admin_marketing_gift_')]
class AdminGiftController extends AdminBaseController
{
    public function __construct
    (
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
    )
    {
        parent::__construct($formErrorsService, $managerRegistry, $requestStack);

        $this->addTemplateVars(
            [
                'controller_name' => 'AdminShopBrandsController',
            ]
        );
    }

    /**
     * Список акций
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $giftInOrderPromotions = $this->managerRegistry->getRepository(GiftInOrder::class)->findAll();

        $this->addTemplateVars(
            [
                'giftInOrderPromotions' => $giftInOrderPromotions,
            ]
        );

        return $this->render('admin/marketing/gift/list.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Добавление акции
     */
    #[Route('/add', name: 'add')]
    public function addGiftInOrderPromotion() : Response
    {
        return $this->render('admin/marketing/gift/add.html.twig', $this->getTemplateVars());
    }

    /**
     * Редактирование страницы
     */
    #[Route('/edit/{giftInOrderPromotionId}', name: 'edit')]
    public function editGiftInOrderPromotion(int $giftInOrderPromotionId): Response
    {
        $giftInOrderPromotion = $this->managerRegistry->getRepository(GiftInOrder::class)->findOneBy(
            [
                'id' => $giftInOrderPromotionId,
            ]
        );

        $this->addTemplateVars(
            [
                'giftInOrderPromotion' => $giftInOrderPromotion,
            ]
        );

        return $this->render('admin/marketing/gift/edit.html.twig', $this->getTemplateVars());
    }

    /**
     * Действие: Сохранить акцию
     */
    #[Route('/save', name: 'save')]
    public function saveGiftInOrderPromotion(Request $request): Response
    {
        return $this->process(
            $request,
            GiftInOrderPromotionService::class,
            'saveGiftInOrderPromotion',
            GiftInOrderPromotionSaveForm::class,
            'admin_marketing_gift_index',
        );
    }


    /**
     * Удалить акцию
     *
     *
     */
    #[Route('/remove/{id}', name: 'remove')]
    public function removePromotion(int $id, Request $request): Response
    {
        return $this->process(
            $request,
            GiftInOrderPromotionService::class,
            'removeGiftInOrderPromotion',
            GiftInOrderPromotionRemoveForm::class,
        );
    }


    /**
     * Поиск товара
     *
     *
     */
    #[Route('/search/{search}', name: 'search')]
    public function searchProduct(string $search, Request $request): Response
    {
        return $this->process(
            $request,
            ProductService::class,
            'searchProductsByTitleOrSku',
            SearchProductsByNameOrSkuForm::class,
        );
    }

}
