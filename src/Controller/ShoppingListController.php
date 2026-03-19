<?php

namespace App\Controller;

use App\Repository\ShoppingListRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\ShoppingList;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

final class ShoppingListController extends AbstractController
{
    #[Route('/mes-listes', name: 'app_mes_listes', methods: ['GET', 'POST'])]
    public function index(Request $request, ShoppingListRepository $shoppingListRepository, EntityManagerInterface $entityManager): Response {
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute("app_liste");
        }

        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');

            if ($name) {
                $list = new ShoppingList();
                $list->setName($name);
                $list->addUser($user);

                $entityManager->persist($list);
                $entityManager->flush();
            }

            return $this->redirectToRoute('app_mes_listes');
        }

        $lists = $shoppingListRepository->findByUser($user);

        return $this->render('shopping_list/index.html.twig', [
            'lists' => $lists,
        ]);
    }

    #[Route('/list/{id}/delete', name: 'app_shopping_list_delete', methods: ['POST'])]
    public function delete(ShoppingList $shoppingList, EntityManagerInterface $entityManager): Response {
        $user = $this->getUser();

        if (!$shoppingList->getUsers()->contains($user)) {
            throw $this->createAccessDeniedException();
        }

        $entityManager->remove($shoppingList);
        $entityManager->flush();

        return $this->redirectToRoute('app_mes_listes');
    }
}
