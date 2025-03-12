<?php

namespace App\Form;

use App\Entity\OffreDeLocation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LivraisonType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options) : void
    {
        $builder
            ->add('LivraisonDisponible', CheckboxType::class, [
                'label' => 'Proposer la livraison ?',
                'required' => false,
            ])
            ->add('lieuLivraison', TextType::class, [
                'label' => 'Lieu de livraison',
                'required' => false,
            ])
            ->add('prixLivraison', MoneyType::class, [
                'label' => 'Prix de la livraison (€)',
                'required' => false,
                'currency' => 'EUR',
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Enregistrer'
            ]);

    }

    public function configureOptions(OptionsResolver $resolver) : void
    {
        $resolver->setDefaults([
            'data_class' => OffreDeLocation::class
        ]);
    }
}