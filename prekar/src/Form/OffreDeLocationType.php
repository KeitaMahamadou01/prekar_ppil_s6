<?php

namespace App\Form;

use App\Entity\Administrateur;
use App\Entity\Emprunteur;
use App\Entity\OffreDeLocation;
use App\Entity\Voiture;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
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
            ->add('suspendue', ChoiceType::class, [
                'label' => 'Suspendue',
                'choices' => [
                    'Vrai' => true,
                    'Faux' => false,
                ],
                'expanded' => true, // Rendre comme des boutons radio (ou cases à cocher si multiple=true)
                'multiple' => false,
            ])
            ->add('garage')
            ->add('livraison')
            ->add('Voiture', EntityType::class, [
                'class' => Voiture::class,
                'choice_label' => function (Voiture $voiture) {
                    $annee = $voiture->getAnneeMiseEnService() ? $voiture->getAnneeMiseEnService()->format('Y') : 'N/A';
                    return sprintf('%d - Marque: %s, Modèle: %s,Année: %s, Km: %d', $voiture->getId(), $voiture->getMarque(), $voiture->getModele(), $annee, $voiture->getKilometrage() ?? 0);
                },
                'placeholder' => 'Sélectionner une voiture',
                'required' => true,
            ])
            ->add('prixMin', NumberType::class, [
                'required' => false,
                'label' => 'Prix (minimum 20 €)',
                'attr' => ['min' => 20, 'step' => 0.01],
            ]);

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => OffreDeLocation::class,
        ]);
    }
}
