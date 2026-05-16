<?php
declare(strict_types=1);

namespace App\Controller\Site;

use App\Entity\Brand;
use App\Form\Site\FeedBackSendMessageForm;
use App\Form\Site\SubscribeForm;
use Symfony\Bundle\SecurityBundle\Security;
use App\Dto\Errors\FormServiceErrorDto;
use App\Entity\Post;
use App\Entity\Product;
use App\Entity\Slide;
use App\Entity\User;
use App\Event\UserRegistrationEvent;
use App\Form\Site\UserRegistrationForm;
use App\Service\Site\CartService;
use App\Service\Site\WishlistService;
use App\Service\UserService;
use DateTime;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;


/**
 * Контроллер статических страниц
 */
#[Route('/', name: 'site_page_')]
class PageController extends SiteBaseController
{
    private readonly Security $security;
    private readonly ObjectManager $entityManager;

    public function __construct
    (
        ManagerRegistry $managerRegistry,
        RequestStack    $requestStack,
        Security        $security,
        CartService     $cartService,
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EventDispatcherInterface $eventDispatcher,
        WishlistService  $wishlistService,
        FormFactoryInterface $formFactory,
    )
    {
        parent::__construct($managerRegistry, $requestStack, $security, $cartService, $wishlistService, $formFactory);
        $this->security = $security;
        $this->entityManager   = $managerRegistry->getManager();


        $this->addTemplateVars(
            [
                'controller_name' => 'PageController',
            ]
        );
    }


    /**
     * Главная страница
     *
     * @param string|null $alias
     */
    #[Route('/', name: 'index')]
    public function showPage(string $alias = null): Response
    {
        $products           = $this->managerRegistry->getRepository(Product::class)->getNewProducts(8);
        $relatedProducts    = $this->managerRegistry->getRepository(Product::class)->getRandomProducts(8);
        $noDiscountProducts = $this->managerRegistry->getRepository(Product::class)->getRandomProductsWithoutDiscountProducts(8);


        $posts = $this->managerRegistry->getRepository(Post::class)->findBy(
            [
                'isActive' => 1,
            ],
            ['createdAt' => 'DESC'],
            8,
            0
        );
        $currentDate = new DateTime();
        $slides = $this->managerRegistry->getRepository(Slide::class)->getActiveSlides($currentDate);

        /** @var Product[] $discountProducts */
        $discountProducts = $this->managerRegistry->getRepository(Product::class)->getRandomDiscountProducts(8);

        $brands = $this->entityManager->getRepository(Brand::class)->findWithProducts();


        $subscribeForm = $this->createForm(SubscribeForm::class);

        $this->addTemplateVars([
            'products'           => $products,
            'posts'              => $posts,
            'slides'             => $slides,
            'discountProducts'   => $discountProducts,
            'relatedProducts'    => $relatedProducts,
            'noDiscountProducts' => $noDiscountProducts,
            'brands'             => $brands,
            'subscribeForm' => $subscribeForm->createView(),
        ]);

        return $this->render('site/index.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: О компании
     */
    #[Route('/about', name: 'site_about')]
    public function about(): Response
    {
        $posts = $this->managerRegistry->getRepository(Post::class)->findBy(
            [
                'isActive' => 1,
            ],
            ['createdAt' => 'DESC'],
            8,
            0
        );

        $this->addTemplateVars(
            [
                'posts' => $posts,
            ]
        );


        $contactsForm = $this->formFactory->create(FeedBackSendMessageForm::class);
        $this->addTemplateVars([
            'contactsForm' => $contactsForm->createView(),

        ]);

        return $this->render('site/about.html.twig', $this->getTemplateVars());
    }


    /**
     * Страница: Оплата и доставка
     */
    #[Route('/delivery', name: 'site_delivery')]
    public function delivery(): Response
    {
        $posts = $this->managerRegistry->getRepository(Post::class)->findBy(
            [
                'isActive' => 1,
            ]
        );

        $this->addTemplateVars([
            'posts' => $posts,
        ]);

        return $this->render('site/delivery.html.twig', $this->getTemplateVars());
    }

    /**
     * Страница: Соглашение
     */
    #[Route('/consent', name: 'consent')]
    public function consent(): Response
    {
        return  $this->render('site/text-consent.html.twig', $this->getTemplateVars());
    }

    /**
     * Подтверждение электронной почты
     *
     *
     */
    #[Route('/account/confirm/email/{token}', name: 'account-confirm-email')]
    public function confirmEmail(string $token): Response
    {
        /** @var User $user */
        $user = $this->security->getUser();
        if ($token == $user->getEmailConfirmToken()) {
            $user->setEmailConfirmed(true);

            $this->entityManager->persist($user);
            $this->entityManager->flush();
        }

        return $this->redirectToRoute('site_user_account-details');
    }


    /**
     * Страница: Личный кабинет
     */
    #[Route('/account', name: 'account')]
    public function profile(): Response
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
     * Действие: Регистрация пользователя (POST запрос)
     *
     *
     */
    #[Route('/registration', name: 'registration', methods: 'POST')]
    public function registration(Request $request, UserService $userService): Response
    {
        $getParameters   = $request->query->all();
        $routeParameters = (array) $request->attributes->get('_route_params');

        if (!$request->isXMLHttpRequest()) {
            parse_str($request->getContent(), $postParameters);
        } else {
            $postParameters = (array) json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
        }
        $requestParameters = array_merge($getParameters, $postParameters, $routeParameters);


        $form = $this->createForm(UserRegistrationForm::class);
        $form->submit($requestParameters);
        $errors = [];

        $requestEntity = $form->getData();
        if (!$form->isValid()) {

            $errorClass = new FormServiceErrorDto();

            $commonErrors = [];
            foreach ($form->getErrors() as $error) {
                $commonErrors[] = $error->getMessage();
            }
            $errorClass->message = implode(' ', $commonErrors);

            foreach ($form->all() as $formField) {
                if ($formField instanceof FormInterface) {
                    $fieldErrors = [];
                    foreach ($formField->getErrors() as $fieldError) {
                        $fieldErrors[] = $fieldError->getMessage();
                    }

                    if (!$fieldErrors) {
                        continue;
                    }

                    $errorClass->errorSchema[] = (object) [
                        'name'         => $formField->getName(),
                        'errorMessage' => implode(' ', $fieldErrors),
                    ];
                }
            }

            foreach ($errorClass->errorSchema as $formError) {
                $errors[$formError->name][] = $formError->errorMessage;
            }

            if ($requestEntity->password != $requestEntity->confirmPassword) {
                $errors['password'][] = 'Поле «пароль» должно совпадать с полем «подтверждение пароля».';
                $errors['confirmPassword'][] = 'Поле «подтверждение пароля» должно совпадать с полем «пароль».';
            }

        } else {
            if ($requestEntity->password != $requestEntity->confirmPassword) {
                $errors['password'][] = 'Поле «пароль» должно совпадать с полем «подтверждение пароля».';
                $errors['confirmPassword'][] = 'Поле «подтверждение пароля» должно совпадать с полем «пароль».';
            }
        }

        $user = $this->managerRegistry->getRepository(User::class)->findOneBy(
            [
                'email' => $requestEntity->email,
            ]
        );

        if (!empty($user)) {
            $errors['email'][] = 'Пользователь с такой электронной почтой уже существует.';
        }

        if (count($errors) == 0)
        {
            $response = $userService->createUser($requestEntity);

            if ($response->status === true)
            {
                $this->addTemplateVars([
                    'registration_complete' => true,
                ]);
                $userRegistrationEvent = new UserRegistrationEvent($response->user);
                $this->eventDispatcher->dispatch($userRegistrationEvent, UserRegistrationEvent::NAME);
            }
        }

        $this->addTemplateVars([
            'errors' => $errors,
        ]);

        return $this->render('security/registration.html.twig', $this->getTemplateVars());
    }

    #[Route('/registration', name: 'registrationForm', methods: 'GET')]
    public function registrationPage() : Response
    {
        return $this->render('security/registration.html.twig', $this->getTemplateVars());
    }

}
