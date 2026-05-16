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
#[Route('/admin/shop/settings', name: 'admin_shop_settings_')]
class AdminShopSettingsController extends AdminBaseController
{
    private ObjectManager $entityManager;

    public function __construct
    (
        FormErrorsService $formErrorsService,
        ManagerRegistry   $managerRegistry,
        RequestStack      $requestStack,
        BrandService      $brandService,
    )
    {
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
     * Страница настроек
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('admin/shop/settings/general.html.twig', $this->getTemplateVars());
    }
}