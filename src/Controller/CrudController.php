<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;


class CrudController extends AbstractController
{
    #[IsGranted('ROLE_ADMIN')]
    #[Route("/crud", name: "crud")]
    public function index(): Response
    {
        return $this->render('crud/crud.html.twig');
    }

    
}

