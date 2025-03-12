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
}
