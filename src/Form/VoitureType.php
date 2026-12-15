<?php

namespace App\Form;

use App\Entity\Marque;
use App\Entity\Voiture;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VoitureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('modele')
            ->add('km')
            ->add('prix')
            ->add('nbrProprietaire')
            ->add('cylindre')
            ->add('puissance')
            ->add('carburant')
            ->add('dateCirculation')
            ->add('transmission')
            ->add('description')
            ->add('options')
            ->add('imageCover')
            ->add('slug')
            ->add('marque', EntityType::class, [
                'class' => Marque::class,
                'choice_label' => 'id',
            ])
            ->add("images", CollectionType::class, [
                "entry_type" => ImageType::class,
                "allow_add" => true, // permet d'ajouter des éléments et surtout d'avoir data_prototype comme attribut
                "allow_delete" => true, // permet de supprimer une entrée pour l'édition
                "by_reference" => false, // appelle addImage()/removeImage() sur Voiture
                "label" => false
            ])
        ;
        
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Voiture::class,
        ]);
    }
}
