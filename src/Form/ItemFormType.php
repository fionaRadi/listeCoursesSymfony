<?php

namespace App\Form;

use App\Entity\Item;
use App\Entity\Shop;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class ItemFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', null,  ['label' => "Nom"])
            ->add('price')
            ->add('image', FileType::class, [
                'label' => 'Image du produit','mapped' => false, 'required' => false,         
                'constraints' => [
                    new File(['maxSize' => '5M', 'mimeTypes' => ['image/jpeg','image/png','image/gif',],
                        'mimeTypesMessage' => 'Veuillez uploader une image valide (jpeg, png, gif)',])],
            ])

            ->add('shops', EntityType::class, [
                'class' => Shop::class,
                'choice_label' => 'name',
                'multiple' => true,
                'required' => false,
                'label' => 'Magasins'

            ])
            ->add('type', EntityType::class, [
                'class' => \App\Entity\ItemType::class,
                'choice_label' => 'name',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Item::class,
        ]);
    }
}
