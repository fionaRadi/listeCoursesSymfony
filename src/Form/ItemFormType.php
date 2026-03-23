<?php

namespace App\Form;

use App\Entity\Item;
use App\Entity\Shop;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType; // AJOUTEZ CETTE LIGNE
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ItemFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('image_path', null, [  // Ajoutez des options pour image_path
                'required' => false,
                'label' => 'Image (URL ou chemin)'
            ])
            ->add('shops', EntityType::class, [
                'class' => Shop::class,
                'choice_label' => 'name',  // CHANGEZ de 'id' à 'name' pour afficher le nom
                'multiple' => true,
                'required' => false,
                'label' => 'Magasins',
                'attr' => ['class' => 'form-control']
            ])
            ->add('type', EntityType::class, [
                'class' => \App\Entity\ItemType::class,
                'choice_label' => 'name',
                'required' => false,
                'label' => 'Type d\'article',
                'placeholder' => 'Sélectionner un type',
                'attr' => ['class' => 'form-control']
            ])
            ->add('price', NumberType::class, [
                'label' => 'Prix (€)',
                'required' => false,
                'attr' => [
                    'step' => '0.01',
                    'placeholder' => '0.00',
                    'class' => 'form-control'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Item::class,
            'csrf_protection' => false, // Ajoutez cette ligne pour désactiver CSRF
        ]);
    }
}
