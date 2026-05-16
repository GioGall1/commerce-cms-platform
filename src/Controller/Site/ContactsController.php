<?php
declare(strict_types=1);

namespace App\Controller\Site;


use App\Form\Site\FeedBackSendMessageForm;
use Symfony\Bundle\SecurityBundle\Security;
use App\Dto\Response\ActionFailedResponse;
use App\Dto\Response\ActionSuccessResponse;
use App\Event\SendMessageEvent;
use App\Service\FeedbackService;
use App\Service\FormErrorsService;
use App\Service\Site\CartService;
use App\Service\Site\WishlistService;
use App\Service\SubscriberService;
use Doctrine\Persistence\ManagerRegistry;
use Exception;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\Site\SubscribeForm;
use App\Dto\Requests\Site\SubscribeFormRequest;

/**
 * Контроллер статических страниц
 */
#[Route('/', name: 'site_contacts_')]
class ContactsController extends SiteBaseController
{
    public function __construct
    (
        ManagerRegistry $managerRegistry,
        Security                 $security,
        CartService              $cartService,
        RequestStack             $requestStack,
        WishlistService          $wishlistService,
        private readonly EventDispatcherInterface $eventDispatcher,
        private readonly FeedbackService          $feedbackService,
        private readonly FormErrorsService        $formErrorsService,
        private readonly SubscriberService        $subscriberService,
        FormFactoryInterface $formFactory,
    )
    {
        parent::__construct($managerRegistry, $requestStack, $security, $cartService, $wishlistService, $formFactory);

        $this->addTemplateVars(
            [
                'controller_name' => 'ContactsController',
            ]
        );
    }

    /**
     * Страница: Контакты
     */
    #[Route('/contacts', name: 'index')]
    public function contacts(): Response
    {
        $contactsForm = $this->formFactory->create(FeedBackSendMessageForm::class);


        $this->addTemplateVars([
            'contactsForm' => $contactsForm->createView(),

        ]);

        return $this->render('site/contact.html.twig', $this->getTemplateVars());
    }


    /**
     * Действие: Отправить сообщение
     */
    #[Route('/feedback/sendMessage', name: 'send_message', methods: 'POST')]
    public function sendMessage(Request $request): JsonResponse
    {
        $form = $this->createForm(FeedBackSendMessageForm::class, null, [
            'allow_extra_fields' => true,
        ]);

        parse_str($request->getContent(), $json);
        $form->handleRequest($request);
        $form->submit(array_merge($json, $request->request->all()));

        if (!$form->isSubmitted()) {
            return $this->json(new ActionFailedResponse('Форма не была отправлена'));
        }

        if (!$form->isValid()) {
            return $this->handleInvalidForm($form);
        }

        return $this->handleValidForm($form);
    }

    private function handleValidForm($form): JsonResponse
    {
        $response = new ActionSuccessResponse('Спасибо за обращение! Мы свяжемся с вами как можно скорее.');
        $feedbackFormRequest = $form->getData();

        try {
            $sendMessageEvent = new SendMessageEvent($feedbackFormRequest);
            $this->eventDispatcher->dispatch($sendMessageEvent, SendMessageEvent::NAME);
        } catch (Exception $e) {
            $response = new ActionFailedResponse($e->getMessage());
        }

        return $this->json($response);
    }

    private function handleInvalidForm($form): JsonResponse
    {
        $formErrors = $this->formErrorsService->getErrorsFromForm($form);
        $response = new ActionFailedResponse('Проверьте правильность введенных данных.', $formErrors->errorSchema[0]->errorMessage);

        return $this->json($response);
    }


    /**
     * Действие: Подписаться на рассылку
     *
     *
     */
    #[Route('/feedback/subscribe', name: 'subscribe', methods: 'POST')]
    public function subscribe(Request $request): JsonResponse
    {
        $response = null;
        $form = $this->createForm(SubscribeForm::class, null, [
            'allow_extra_fields' => true,
        ]);

        parse_str($request->getContent(), $json);

        $form->handleRequest($request);

        $form->submit(array_merge($json, $request->request->all()));

        if (!$form->isValid()) {

            $formErrors = $this->formErrorsService->getErrorsFromForm($form);

            $response = new ActionFailedResponse();
            $response->message = 'Проверьте правильность введенных данных.';

            $response->error = $formErrors->errorSchema[0]->errorMessage;
            // todo: вывод ошибок
        } else {

            if ($form->isSubmitted()) {
                $requestEntity = $form->getData();

                $response = $this->subscriberService->addSubscriber($requestEntity);
            }
        }

        return $this->json($response, $response->responseStatusCode);
    }
}