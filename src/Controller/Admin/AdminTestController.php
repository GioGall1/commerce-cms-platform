<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Doctrine\Persistence\ManagerRegistry;
use JetBrains\PhpStorm\Pure;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


#[Route('/admin', name: 'admin_test_')]
class AdminTestController extends AbstractController
{

    #[Pure]
    public function __construct(private readonly ManagerRegistry $managerRegistry)
    {
    }


    #[Route('/test', name: 'test')]
    public function test(): Response
    {
        return $this->render('admin/test.html.twig', [
            'controller_name' => 'AdminTestController',
        ]);
    }

}
