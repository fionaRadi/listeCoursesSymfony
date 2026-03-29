<?php

namespace App\DataFixtures;

use App\Entity\Shop;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ShopFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $shops = [
            'Carrefour',
            'Leclerc',
            'Auchan',
            'Intermarché',
            'Lidl',
            'Aldi',
            'Casino',
            'Monoprix',
            'Franprix',
            'Grand Frais'
        ];

        foreach ($shops as $index => $shopName) {
            $shop = new Shop();
            $shop->setName($shopName);
            $manager->persist($shop);

            $this->addReference('shop_' . $index, $shop);
        }

        $manager->flush();

        echo "Magasins ajoutés avec succès !\n";
    }
}
