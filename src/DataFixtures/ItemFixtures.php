<?php

namespace App\DataFixtures;

use App\Entity\Item;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use App\Entity\ItemType;
use App\Entity\Shop;

class ItemFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $types = [];
        for ($i = 0; $i < 9; $i++) {
            $types[] = $this->getReference('item_type_' . $i, ItemType::class);
        }

        $shops = [];
        for ($i = 0; $i < 10; $i++) {
            $shops[] = $this->getReference('shop_' . $i, Shop::class);
        }

        $itemsData = [
            ['Pomme', 1.20],
            ['Banane', 1.10],
            ['Lait', 1.50],
            ['Pain', 2.00],
            ['Fromage', 3.50],
            ['Poulet', 7.90],
            ['Riz', 2.20],
            ['Pâtes', 1.80],
            ['Tomate', 2.50],
            ['Carotte', 1.30],
        ];

        foreach ($itemsData as $data) {
            $item = new Item();

            $item->setName($data[0]);
            $item->setPrice($data[1]);
            $item->setImagePath(null);

            $item->setType($types[array_rand($types)]);

            $randomKeys = array_rand($shops, rand(1, 3));

            if (!is_array($randomKeys)) {
                $randomKeys = [$randomKeys];
            }

            foreach ($randomKeys as $key) {
                $item->addShop($shops[$key]);
            }

            $manager->persist($item);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            ItemTypeFixtures::class,
            ShopFixtures::class,
        ];
    }
}