<?php

namespace App\Form;

use App\Entity\Location;
use App\Entity\OffreDeLocation;
use App\Entity\Emprunteur;
use App\Entity\Administrateur;
use App\Entity\Juriste;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LocationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

            // Date de début
            ->add('dateDebut', DateType::class, [
                'widget' => 'single_text',
            ])
            // Date de fin
            ->add('dateFin', DateType::class, [
                'widget' => 'single_text',
            ])
            // Tarif
            // Kilomètres parcourus
            ->add('kmParcourus', IntegerType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Location::class,
        ]);
    }
}
