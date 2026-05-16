<?php
declare(strict_types=1);

namespace App\Controller\Site;



use Symfony\Bundle\SecurityBundle\Security;
use App\Dto\Response\ActionFailedResponse;
use App\Entity\Brand;
use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\Category;
use App\Entity\Order;
use App\Entity\Tag;
use App\Form\Site\SaveUserDataForm;
use App\Form\Site\UserRegistrationForm;
use App\Service\Site\CartService;
use App\Service\Site\WishlistService;
use App\Service\UserService;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Контроллер пользователей
 *
 */
#[Route('/', name: 'site_user_')]
class UserController extends SiteBaseController {

    public ManagerRegistry $managerRegistry;
    private readonly Security $security;

    public function __construct(
        ManagerRegistry $managerRegistry,
        Security        $security,
        RequestStack    $requestStack,
        CartService     $cartService,
        private readonly UserService     $userService,
        WishlistService  $wishlistService,
        FormFactoryInterface $formFactory,
    )
    {
        parent::__construct($managerRegistry, $requestStack, $security, $cartService, $wishlistService, $formFactory);

        $this->managerRegistry = $managerRegistry;
        $this->cartService     = $cartService;
        $this->security        = $security;

        $this->addTemplateVars(
            [
                'controller_name' => 'UserController',
            ]
        );
    }

    #[Route('/registration', name: 'registration')]
    public function registration(Request $request): Response
    {

        if ($request->isMethod('POST')) {
            var_dump($request->getContent());
            exit();
        }

        return $this->render('security/registration.html.twig', [
            'controller_name'   => 'SiteBaseController',
        ]);
    }


    /**
     * Страница: История заказов
     */
    #[Route('/account-history', name: 'account-history')]
    public function ordersHistory(): Response
    {
        $userOrders = $this->managerRegistry->getRepository(Order::class)->findBy(
            [
                'User' => $this->getUser(),
            ]
        );

        $this->addTemplateVars([
            'userOrders' => $userOrders,
        ]);


        return $this->render('site/account-history.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Данные аккаунта
     */
    #[Route('/account-details', name: 'account-details')]
    public function accountDetail(): Response
    {
        $user = $this->security->getUser();
        $this->addTemplateVars(
            [
                'user' => $user
            ]
        );

        return $this->render('site/account-details.html.twig', $this->getTemplateVars());
    }

    /**
     * Действие: Сохранить данные клиента
     *
     *
     */
    #[Route('/account-details/save', name: 'save-account-details')]
    public function saveAccountDetail(Request $request): Response
    {
        $getParameters   = $request->query->all();
        $routeParameters = (array) $request->attributes->get('_route_params');

        if (!$request->isXMLHttpRequest()) {
            parse_str($request->getContent(), $postParameters);
        } else {
            $postParameters = (array) json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
        }
        $requestParameters = array_merge($getParameters, $postParameters, $routeParameters);


        $form = $this->createForm(SaveUserDataForm::class);
        $form->submit($requestParameters);

        $requestEntity = $form->getData();
        if ($form->isValid()) {
            $user = $this->security->getUser();
            $response = $this->userService->saveUserData($user, $requestEntity);
        } else {
            foreach ($form->getErrors() as $error) {
                $commonErrors[] = $error->getMessage();
                var_dump($error->getMessage());

            }
          #  var_dump($commonErrors);

            $response = new ActionFailedResponse();
        }


        return $this->json($response);
    }

}
