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
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ShoppingListController extends AbstractController
{

    #[Route('/mes-listes', name: 'app_mes_listes', methods: ['GET', 'POST'])]
    public function index(Request $request, ShoppingListRepository $shoppingListRepository, EntityManagerInterface $entityManager): Response {
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute("app_login");
        }

        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');
            $selectedListIds = $request->request->all('selected_lists');

            if ($name) {
                $list = new ShoppingList();
                $list->setName($name);
                $list->setOwner($user);
                $list->addUser($user);

                $entityManager->persist($list);
                $entityManager->flush(); 

                if (!empty($selectedListIds)) {
                    $qb = $entityManager->createQueryBuilder();
                    $results = $entityManager->createQueryBuilder()
                        ->select('sli')
                        ->from('App\Entity\ShoppingListItem', 'sli')
                        ->join('sli.ShoppingList', 'sl') 
                        ->where('sl.id IN (:ids)')
                        ->andWhere('sli.bought = 0')
                        ->setParameter('ids', $selectedListIds)
                        ->getQuery()
                        ->getResult();

                    foreach ($results as $oldItem) {
                        $newItem = new ShoppingListItem();
                        $newItem->setShoppingList($list);
                        $newItem->setItem($oldItem->getItem());
                        $newItem->setQuantity($oldItem->getQuantity());
                        $newItem->setBought(false);

                        $entityManager->persist($newItem);
                    }
                    $entityManager->flush();
                }
                return $this->redirectToRoute('app_mes_listes');
            }
        }

        $lists = $shoppingListRepository->findByUser($user);

        // Calculer les totaux
        $totalBudget = 0;
        $totalSpent = 0;

        foreach ($lists as $list) {
            $totalBudget += $list->getTotalBudget();
            $totalSpent += $list->getTotalSpent();
        }

        // Récupérer les statistiques
        $stats = $shoppingListRepository->findStatsByUser($user);

        return $this->render('shopping_list/index.html.twig', [
            'lists' => $lists,
            'totalBudget' => $totalBudget,
            'totalSpent' => $totalSpent,
            'stats' => $stats,
        ]);
    }

    #[Route('/mes-listes/{id}', name: 'app_shopping_list_details', methods: ['GET', 'POST'])]
    public function details(ShoppingList $shoppingList, ItemRepository $itemRepository, ItemTypeRepository $typeRepository,
    ShopRepository $shopRepository, EntityManagerInterface $entityManager, Request $request): Response {
        $user = $this->getUser();

        if (
            $shoppingList->getOwner() !== $user &&
            !$shoppingList->getUsers()->contains($user)
        ) {
            throw $this->createAccessDeniedException();
        }

        $items = $itemRepository->findAll();
        $itemTypes = $typeRepository->findAll();
        $shops = $shopRepository->findAll();

        if ($request->isMethod('POST')) {
            $itemId = $request->request->get('item_id');
            $quantity = (int) $request->request->get('quantity');

            if ($itemId && $quantity > 0) {
                $item = $itemRepository->find($itemId);

                if ($item) {
                    $existingItem = $entityManager->getRepository(ShoppingListItem::class)
                        ->findOneBy([
                            'ShoppingList' => $shoppingList,
                            'item' => $item
                        ]);

                    if ($existingItem) {
                        $existingItem->setQuantity($existingItem->getQuantity() + $quantity);
                    
                    } else {

                        $shoppingListItem = new ShoppingListItem();
                        $shoppingListItem->setShoppingList($shoppingList);
                        $shoppingListItem->setItem($item);
                        $shoppingListItem->setQuantity($quantity);
                        $shoppingListItem->setBought(false);

                        $entityManager->persist($shoppingListItem);
                    }

                    $entityManager->flush();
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

        if ($shoppingList->getOwner() !== $user) {
            throw $this->createAccessDeniedException();
        }

        $entityManager->remove($shoppingList);
        $entityManager->flush();

        return $this->redirectToRoute('app_mes_listes');
    }


    #[Route('/mes-listes/{id}/item/{itemId}/toggle', name: 'app_shopping_list_item_toggle', methods: ['POST'])]
    public function toggleItem(ShoppingList $shoppingList, int $itemId, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (
            $shoppingList->getOwner() !== $user &&
            !$shoppingList->getUsers()->contains($user)
        ) {
            throw $this->createAccessDeniedException();
        }

        $shoppingListItem = $entityManager->getRepository(ShoppingListItem::class)->find($itemId);

        if ($shoppingListItem && $shoppingListItem->getShoppingList() === $shoppingList) {
            $shoppingListItem->setBought(!$shoppingListItem->isBought());
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_shopping_list_details', ['id' => $shoppingList->getId()]);
    }

    #[Route('/mes-listes/{listId}/item/{itemId}/delete', name: 'app_shopping_list_item_delete', methods: ['POST'])]
    public function deleteItem(int $listId, int $itemId, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $shoppingList = $entityManager->getRepository(ShoppingList::class)->find($listId);

        if (
            $shoppingList->getOwner() !== $user &&
            !$shoppingList->getUsers()->contains($user)
        ) {
            throw $this->createAccessDeniedException();
        }

        $shoppingListItem = $entityManager->getRepository(ShoppingListItem::class)->find($itemId);

        if ($shoppingListItem && $shoppingListItem->getShoppingList() === $shoppingList) {
            $entityManager->remove($shoppingListItem);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_shopping_list_details', ['id' => $listId]);
    }

    #[Route('/mes-listes/{id}/share', name: 'app_shopping_list_share', methods: ['POST'])]
    public function share(
        ShoppingList $shoppingList,
        Request $request,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager
    ): Response {

        $currentUser = $this->getUser();

        if ($shoppingList->getOwner() !== $currentUser) {
            throw $this->createAccessDeniedException();
        }

        $username = $request->request->get('username');

        if (!$username) {
            $this->addFlash('error', 'Nom utilisateur requis');
            return $this->redirectToRoute('app_shopping_list_details', [
                'id' => $shoppingList->getId()
            ]);
        }

        $user = $userRepository->createQueryBuilder('u')
            ->where('u.username = :username OR u.email = :username')
            ->setParameter('username', $username)
            ->getQuery()
            ->getOneOrNullResult();

        if (!$user) {
            $this->addFlash('error', 'Utilisateur introuvable');
            return $this->redirectToRoute('app_shopping_list_details', [
                'id' => $shoppingList->getId()
            ]);
        }

        if ($user === $currentUser) {
            $this->addFlash('error', 'Tu ne peux pas te partager la liste');
            return $this->redirectToRoute('app_shopping_list_details', [
                'id' => $shoppingList->getId()
            ]);
        }

        if (!$shoppingList->getUsers()->contains($user)) {
            $shoppingList->addUser($user);
            $entityManager->flush();
        }

        $this->addFlash('success', 'Liste partagée avec succès');

        return $this->redirectToRoute('app_shopping_list_details', [
            'id' => $shoppingList->getId()
        ]);
    }
}
