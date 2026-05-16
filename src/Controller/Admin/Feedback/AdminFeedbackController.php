<?php
declare(strict_types=1);

namespace App\Controller\Admin\Feedback;


use App\Controller\Admin\AdminBaseController;
use App\Service\FormErrorsService;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 *  Контроллер Обратной связи
 */

#[Route('/admin/feedback', name: 'admin_feedback_')]
class AdminFeedbackController extends AdminBaseController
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
                'controller_name' => 'AdminFeedbackController',
            ]
        );
    }

    /**
     * Страница списка сообщений от покупателей (Обратная связь)
     */
    #[Route('/', name: 'index')]
    public function index(): Response
    {
       return $this->render('/admin/feedback/list.html.twig', $this->getTemplateVars());
    }

    /**
     * Страница просмотра сообщения (Обратная связь)
     */
    #[Route('/message', name: 'message')]
    public function message(): Response
    {
        return $this->render('/admin/feedback/message.html.twig', $this->getTemplateVars());
    }

}
