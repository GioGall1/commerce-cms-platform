<?php
declare(strict_types=1);

namespace App\Controller\Admin\Shop;

use App\Controller\Admin\AdminBaseController;
use App\Service\BrandService;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * Контроллер брендов
 */
#[Route('/admin/shop', name: 'admin_shop_')]
class AdminShopController extends AdminBaseController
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
                'controller_name' => 'AdminShopController',
            ]
        );
    }

    /**
     * Панель управления магазином
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('admin/shop/index.html.twig', $this->getTemplateVars());
    }
}