<?php

namespace App\Form;

use App\Entity\Administrateur;
use App\Entity\Emprunteur;
use App\Entity\OffreDeLocation;
use App\Entity\Voiture;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OffreDeLocationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('debutDispo', null, [
                'widget' => 'single_text',
            ])
            ->add('finDispo', null, [
                'widget' => 'single_text',
            ])
            ->add('prixMin')
            ->add('suspendue')
            ->add('garage')
            ->add('livraison')
            ->add('id_Voiture', EntityType::class, [
                'class' => Voiture::class,
                'choice_label' => 'id',
            ])
            ->add('nom_Utilisateur', EntityType::class, [
                'class' => Emprunteur::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
            ->add('nom_Administrateur', EntityType::class, [
                'class' => Administrateur::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => OffreDeLocation::class,
        ]);
    }
}
