<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\LoueurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class VoitureController extends AbstractController
{
    #[Route('/voiture', name: 'app_voiture')]
    public function index(): Response
    {
        return $this->render('voiture/index.html.twig', [
            'controller_name' => 'VoitureController',
        ]);
    }

    #[Route('/voiture/ajouter', name: 'voiture_ajouter')]
    public function ajouter(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Récupérer l'utilisateur connecté
        $user = $this->getUser();
        // Vérifier si l'utilisateur est bien connecté et est un Loueur
        if (!$user ) {
            $this->addFlash('danger', 'Seuls les loueurs peuvent ajouter une voiture.');
            return $this->redirectToRoute('app_home_page');
        }
        $voiture = new Voiture();
        // Assigner l'utilisateur connecté à la voiture
        $voiture->setNomUtilisateur($user);
        $form = $this->createForm(VoitureType::class, $voiture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($voiture);
            $entityManager->flush();

            $this->addFlash('success', 'Voiture ajoutée avec succès !');

            return $this->redirectToRoute('app_home_page'); // Redirige vers la même page
        }

        return $this->render('voiture/ajouter.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/voiture/modifier/{id}', name: 'voiture_modifier')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function modifier(int $id, Request $request, EntityManagerInterface $entityManager): Response
    {
        $voiture = $entityManager->getRepository(Voiture::class)->find($id);
        if (!$voiture) {
            throw $this->createNotFoundException('Voiture non trouvée.');
        }

        $user = $this->getUser();

        if ($voiture->getNomUtilisateur() !== $user) {
            $this->addFlash('danger', 'Vous n\'êtes pas autorisé à modifier cette voiture.');
            return $this->redirectToRoute('app_tableau_de_bord');
        }

        $form = $this->createForm(VoitureType::class, $voiture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Voiture modifiée avec succès !');

            return $this->redirectToRoute('app_tableau_de_bord');
        }

        return $this->render('voiture/modifier.html.twig', [
            'form' => $form->createView(),
            'voiture' => $voiture,
        ]);
    }
}
