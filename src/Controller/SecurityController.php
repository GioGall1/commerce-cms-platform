<?php
declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\SecurityBundle\Security;
use App\Controller\Site\SiteBaseController;
use App\Service\Site\CartService;
use App\Service\Site\WishlistService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

/**
 * Контроллер авторизации
 */
class SecurityController extends SiteBaseController
{
    public function __construct
    (
        ManagerRegistry $managerRegistry,
        RequestStack    $requestStack,
        CartService     $cartService,
        Security        $security,
        WishlistService  $wishlistService,
        FormFactoryInterface $formFactory
    )
    {
        parent::__construct($managerRegistry, $requestStack, $security, $cartService, $wishlistService, $formFactory);

        $this->addTemplateVars(
            [
                'controller_name' => 'SecurityController',
            ]
        );
    }

    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
             return $this->redirectToRoute('site_page_account');
        }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        $this->addTemplateVars(
            [
                'last_username' => $lastUsername,
                'error'         => $error,
            ]
        );

        return $this->render('security/login.html.twig', $this->getTemplateVars());
    }

    #[Route(path: '/forgot-password', name: 'forgot_password')]
    public function forgotPassword(AuthenticationUtils $authenticationUtils): Response
    {
        // if ($this->getUser()) {
        //     return $this->redirectToRoute('target_path');
        // }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        $this->addTemplateVars(
            [
                'last_username' => $lastUsername,
                'error'         => $error,
            ]
        );

        return $this->render('security/forgot_password.html.twig', $this->getTemplateVars());
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): never
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
