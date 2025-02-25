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
    #[IsGranted('ROLE_LOUEUR')]
    public function ajouter(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Récupérer l'utilisateur connecté
        $user = $this->getUser();
        // Vérifier si l'utilisateur est bien connecté et est un Loueur
        if ($user ) {
            $this->addFlash('danger', 'Seuls les loueurs peuvent ajouter une voiture.');
            return $this->redirectToRoute('app_voiture');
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

            return $this->redirectToRoute('voiture_ajouter'); // Redirige vers la même page
        }

        return $this->render('voiture/ajouter.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
