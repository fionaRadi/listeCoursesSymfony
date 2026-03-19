<?php

namespace App\Controller;

use App\Repository\ShoppingListRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\ShoppingList;
use App\Entity\ShoppingListItem;
use App\Repository\ItemRepository;
use App\Repository\ItemTypeRepository;
use App\Repository\ShopRepository;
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

    #[Route('/mes-listes/{id}', name: 'app_shopping_list_details', methods: ['GET', 'POST'])]
    public function details(ShoppingList $shoppingList, ItemRepository $itemRepository, ItemTypeRepository $typeRepository, 
    ShopRepository $shopRepository, EntityManagerInterface $entityManager, Request $request): Response {

        $items = $itemRepository->findAll();
        $itemTypes = $typeRepository->findAll();
        $shops = $shopRepository->findAll();

        if ($request->isMethod('POST')) {
            $itemId = $request->request->get('item_id');
            $quantity = (int) $request->request->get('quantity');

            if ($itemId && $quantity > 0) {
                $item = $itemRepository->find($itemId);

                if ($item) {
                    $shoppingListItem = new ShoppingListItem();
                    $shoppingListItem->setShoppingList($shoppingList);
                    $shoppingListItem->setItem($item);
                    $shoppingListItem->setQuantity($quantity);

                    $entityManager->persist($shoppingListItem);
                    $entityManager->flush();

                    return $this->redirectToRoute('app_shopping_list_details', [
                        'id' => $shoppingList->getId()
                    ]);
                }
            }
        }

        return $this->render('shopping_list/details.html.twig', [
            'list' => $shoppingList,
            'items' => $items,
            'itemTypes' => $itemTypes,
            'shops' => $shops
        ]);
    }

    #[Route('/mes-listes/{id}/delete', name: 'app_shopping_list_delete', methods: ['POST'])]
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
