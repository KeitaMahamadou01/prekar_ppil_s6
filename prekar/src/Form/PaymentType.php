<?php
// src/Form/PaymentType.php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PaymentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('card_number', TextType::class, [
                'label' => 'Numéro de carte',
                'attr' => ['placeholder' => 'XXXX-XXXX-XXXX-XXXX'],
                'required' => true,
            ])
            ->add('cardholder_name', TextType::class, [
                'label' => 'Nom du titulaire',
                'attr' => ['placeholder' => 'Nom et prénom'],
                'required' => true,
            ])
            ->add('expiration_date', TextType::class, [
                'label' => 'Date d\'expiration',
                'attr' => ['placeholder' => 'MM/AA'],
                'required' => true,
            ])
            ->add('cvv', TextType::class, [
                'label' => 'CVV',
                'attr' => ['placeholder' => 'XXX'],
                'required' => true,
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Payer'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([]);
    }
}