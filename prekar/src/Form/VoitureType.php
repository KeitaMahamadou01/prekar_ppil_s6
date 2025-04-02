<?php

namespace App\Form;

use App\Entity\Loueur;
use App\Entity\OffreDeLocation;
use App\Entity\Voiture;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VoitureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('marque')
            ->add('modele')
            ->add('immatriculation')
            ->add('kilometrage')
            ->add('anneeMiseEnService', null, [
                'widget' => 'single_text',
            ])
            ->add('nbPlaces')
            ->add('volumeCoffre')
            ->add('typeEssence', ChoiceType::class , [
                'choices' => [
                    'Essence' => 'Essence',
                    'Diesel' => 'Diesel',
                    'Hybride' => 'Hybride',
                    'Electrique' => 'Electrique',
                ],
                'placeholder' => 'Sélectionner un type de carburant',
                'required' => true,
                'label' => 'Type Carburant',
            ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Voiture::class,
        ]);
    }
}
