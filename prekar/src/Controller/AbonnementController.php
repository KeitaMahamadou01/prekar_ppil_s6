<?php

namespace App\Controller;

use App\Entity\Abonnement;
use App\Entity\Loueur;
use App\Entity\Emprunteur;
use App\Form\AbonnementType;
use App\Form\PaymentType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

final class AbonnementController extends AbstractController
{
    #[Route('/abonnement', name: 'abonnement_index')]
    public function sabonner(EntityManagerInterface $entityManager, Request $request): Response
    {
        // Récupérer l'utilisateur connecté
        $user = $this->getUser();
        // Vérifier si l'utilisateur est bien connecté et est un Emprunteur
        if (!$user ) {
            $this->addFlash('danger', 'Seuls les emprunteurs peuvent souscrire à un abonnement.');
            return $this->redirectToRoute('app_home_page');
        }
        $abonnement = new Abonnement();

        $form = $this->createForm(AbonnementType::class, $abonnement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($user);
            $entityManager->flush();

            // Traitement de l'abonnement
            $typeAbo = $form->get('type');
            if($typeAbo != null){
                $this->redirectToRoute('abonnement_paiement');
            }
            $dateToday = new DateTime('today');

            $abonnement.setDateDebut($dateToday->format("Y-m-d"));
            
            if($typeAbo=='journalier'){
                $abonnement.setDateFin($dateToday->format("Y-m-d"));
            }
            if($typeAbo=='mensuel'){
                $abonnement.setDateFin((new DateTime("$dateToday +1 mouth"))->format('Y-m-d'));
            }
            if($typeAbo=='annuel'){
                $abonnement.setDateFin((new DateTime("$dateToday +1 year"))->format('Y-m-d'));
            }

            if($typeAbo==null){
                $user.setAbonnement(null);
            }
            else{
                $user.setAbonnement($abonnement);
            }
            

            $this->addFlash('success', 'Abonnement validé');
            return $this->redirectToRoute('app_home_page');
        }
        else{
            $this->addFlash('fail', 'Utilisateur déjà abonné'); // TODO
        }

        return $this->render('abonnement/index.html.twig', [
            'controller_name' => 'AbonnementController',
        ]);
    }

    #[Route('/abonnement/paiement', name: 'abonnement_paiement', methods: ['GET', 'POST'])]
    public function paiement(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Création du formulaire de paiement
        $form = $this->createForm(PaymentType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Comme le paiement est fictif, on considère qu'il est toujours validé
            $this->addFlash('success', 'Paiement effectué avec succès !');
            return $this->redirectToRoute('abonnement_index');
        }

        return $this->render('abonnement/paiement.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
