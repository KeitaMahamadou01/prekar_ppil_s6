<?php

namespace App\Form;

use App\Entity\Conversation;
use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\SecurityBundle\Security;

class ConversationType extends AbstractType
{
    private $security;

    public function __construct(Security $security)
    {
        $this->security = $security;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var Utilisateur $currentUser */
        $currentUser = $this->security->getUser();

        $builder
            ->add('sujet', TextType::class, [
                'label' => 'Sujet de la conversation',
                'attr' => [
                    'placeholder' => 'Entrez un sujet pour cette conversation',
                ],
            ])
            ->add('destinataire', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => function (Utilisateur $utilisateur) {
                    return $utilisateur->getNomUtilisateur() . ' (' . $utilisateur->getPrenom() . ' ' . $utilisateur->getNom() . ')';
                },
                'query_builder' => function (EntityRepository $er) use ($currentUser) {
                    return $er->createQueryBuilder('u')
                        ->where('u.id != :currentUserId')
                        ->andWhere('u.ban = false OR u.ban IS NULL')
                        ->setParameter('currentUserId', $currentUser->getId())
                        ->orderBy('u.nom_Utilisateur', 'ASC');
                },
                'mapped' => false,
                'label' => 'Destinataire',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Conversation::class,
        ]);
    }
} 