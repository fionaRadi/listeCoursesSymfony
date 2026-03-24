<?php

namespace App\Repository;

use App\Entity\ShoppingList;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\User;

/**
 * @extends ServiceEntityRepository<ShoppingList>
 */
class ShoppingListRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ShoppingList::class);
    }

    public function findByUser($user)
    {
        return $this->createQueryBuilder('sl')
            ->join('sl.users', 'u')
            ->where('u = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();
    }

    public function findStatsByUser(User $user): array
    {
        $conn = $this->getEntityManager()->getConnection();

        // Récupérer toutes les listes de l'utilisateur
        $lists = $this->findByUser($user);

        $stats = [
            'total_spent' => 0,
            'total_items_count' => 0,
            'cheapest_item' => null,
            'most_expensive_item' => null,
            'spending_by_type' => [],
            'average_cost_per_item' => 0,
        ];

        $allItems = [];

        foreach ($lists as $list) {
            foreach ($list->getItems() as $listItem) {
                if ($listItem->isBought()) {
                    $item = $listItem->getItem();
                    $price = $item->getPrice();
                    $quantity = $listItem->getQuantity();
                    $totalPrice = $price * $quantity;

                    $stats['total_spent'] += $totalPrice;
                    $stats['total_items_count'] += $quantity;

                    // Pour l'article le plus cher et le moins cher
                    $itemData = [
                        'name' => $item->getName(),
                        'price' => $price,
                        'quantity' => $quantity,
                        'total' => $totalPrice,
                        'type' => $item->getType() ? $item->getType()->getName() : 'Non catégorisé'
                    ];
                    $allItems[] = $itemData;

                    // Répartition par type
                    $typeName = $item->getType() ? $item->getType()->getName() : 'Non catégorisé';
                    if (!isset($stats['spending_by_type'][$typeName])) {
                        $stats['spending_by_type'][$typeName] = 0;
                    }
                    $stats['spending_by_type'][$typeName] += $totalPrice;
                }
            }
        }

        // Trouver l'article le plus cher et le moins cher
        if (!empty($allItems)) {
            usort($allItems, function($a, $b) {
                return $a['price'] <=> $b['price'];
            });
            $stats['cheapest_item'] = $allItems[0];
            $stats['most_expensive_item'] = $allItems[count($allItems) - 1];

            // Calculer la moyenne par article
            $stats['average_cost_per_item'] = $stats['total_spent'] / $stats['total_items_count'];
        }

        // Trier les dépenses par type (ordre décroissant)
        arsort($stats['spending_by_type']);

        return $stats;
    }

    //    /**
    //     * @return ShoppingList[] Returns an array of ShoppingList objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?ShoppingList
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
