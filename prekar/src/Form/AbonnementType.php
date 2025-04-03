<?php

namespace App\Form;

use App\Entity\Abonnement;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AbonnementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type',ChoiceType::class, [
                'label' => 'Type',
                'choices' => [
                    'Journalier (2€/jour)' => 'journalier',
                    'Mensuel (25€/mois)' => 'mensuel',
                    'Annuel (250€/mois)' => 'annuel',
                    'Ne pas s\'abonner' => null
                ],
                'expanded' => true,
                'required' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Abonnement::class,
        ]);
    }
}
