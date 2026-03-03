<?php

namespace App\Controller;

use App\Repository\ShoppingListRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ShoppingListController extends AbstractController
{
    #[Route('/mes-listes', name: 'app_mes_listes')]
    public function index(ShoppingListRepository $shoppingListRepository): Response
    {
        $user = $this->getUser();

        $lists = $shoppingListRepository->findByUser($user);

        return $this->render('shopping_list/index.html.twig', [
            'lists' => $lists,
        ]);
    }
}
