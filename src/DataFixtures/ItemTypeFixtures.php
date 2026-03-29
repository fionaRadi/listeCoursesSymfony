<?php

namespace App\DataFixtures;

use App\Entity\ItemType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ItemTypeFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $types = ['Alimentaire', 'Boisson', 'Légume', 'Fruit', 'Viande', 'Poisson', 'Épicerie', 'Ménager', 'Électroménager'];

        foreach ($types as $index => $typeName) {
            $type = new ItemType();
            $type->setName($typeName);

            $manager->persist($type);

            $this->addReference('item_type_' . $index, $type);
        }

        $manager->flush();
    }
}
