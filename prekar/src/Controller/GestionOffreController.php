<?php

namespace App\Controller;

use App\Entity\OffreDeLocation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GestionOffreController extends AbstractController
{
    #[Route('/gestion/offre', name: 'app_gestion_offre')]
    public function index(): Response
    {
        return $this->render('gestion_offre/index.html.twig', [
            'controller_name' => 'GestionOffreController',
        ]);
    }
    #[Route('/offre/supprimer/{id}', name: 'supprimer_offre', methods: ['DELETE', 'GET'])]
    public function supprimerOffre(int $id, EntityManagerInterface $entityManager): Response
    {
        // Récupérer l'offre par son ID
        $offre = $entityManager->getRepository(OffreDeLocation::class)->find($id);

        if (!$offre) {
            return new Response("Offre avec ID $id introuvable.", Response::HTTP_NOT_FOUND);
        }

        // Supprimer l'offre
        $entityManager->remove($offre);
        $entityManager->flush();

        return new Response("Offre avec ID $id supprimée avec succès.", Response::HTTP_OK);
    }

    #[Route('/offre/{id}/livraison', name: 'offer_livraison')]
    public function modifierLivraison(Request $request, Offer $offer, EntityManagerInterface $em): Response
    {
        // Vérifier si l'utilisateur est bien le propriétaire de l'offre
        if ($this->getUser() !== $offer->getOwner()) {
            throw $this->createAccessDeniedException("Vous n'êtes pas autorisé à modifier cette offre.");
        }

        $form = $this->createForm(LivraisonType::class, $offer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($offer);
            $em->flush();
            $this->addFlash('success', 'Option de livraison mise à jour !');
            return $this->redirectToRoute('offer_list'); // Redirection vers la liste des offres
        }

        return $this->render('offer/livraison.html.twig', [
            'form' => $form->createView(),
            'offer' => $offer
        ]);
    }
}
