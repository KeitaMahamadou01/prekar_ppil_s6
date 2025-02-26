<?php

namespace App\Controller;

use App\Entity\Favoris;
use App\Entity\OffreDeLocation;
use App\Repository\FavorisRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class SessionController extends AbstractController
{
    #[Route('/session', name: 'app_session')]
    public function index(): Response
    {
        return $this->render('session/index.html.twig', [
            'controller_name' => 'SessionController',
        ]);
    }
    #[Route('/set-session', name: 'set_session')]
    public function incrementSession(SessionInterface $session): Response
    {
        // Récupérer l'ID actuel en session, sinon initialiser à 1
        $sessionId = $session->get('session_id', 0) + 1;
        $session->set('session_id', $sessionId);

        return new Response('Session enregistrée avec ID : ' . $sessionId);
    }

    #[Route('/get-session', name: 'get_session')]
    public function getSession(SessionInterface $session): Response
    {
        $sessionId = $session->get('session_id', 'Aucune session active');
        return new Response('ID de la session : ' . $sessionId);
    }


    #[Route('/clear-session', name: 'clear_session')]
    public function clearSession(SessionInterface $session): Response
    {
        $session->clear();
        return new Response('Session supprimée !');
    }

    // Ajouter un favori
    #[Route('/add-favori/{id}', name: 'add_favorite')]
    public function addToFavorites(OffreDeLocation $offre, SessionInterface $session, EntityManagerInterface $entityManager, Security $security): RedirectResponse
    {
        $user = $this->getUser();
        if (!$user) {
            // Si l'utilisateur n'est pas connecté, rediriger vers la page de connexion
            return $this->redirectToRoute('app_login');
        }

        // Vérifier si l'offre existe
        if (!$offre) {
            $this->addFlash('error', 'L\'offre n\'existe pas.');
            return $this->redirectToRoute('app_offre_list');
        }

        // Vérifier si l'offre n'est pas déjà dans les favoris de l'utilisateur
        $favorisRepository = $entityManager->getRepository(Favoris::class);
        $existingFavoris = $favorisRepository->findOneBy([
            'loueur' => $user,
            'offreDeLocation' => $offre,  // Remplacer 'voiture' par 'offreDeLocation'
        ]);

        if ($existingFavoris) {
            $this->addFlash('info', 'Cette offre est déjà dans vos favoris.');
        } else {
            // Créer un nouveau favori
            $favoris = new Favoris();
            $favoris->setLoueur($user);
            $favoris->setOffreDeLocation($offre);  // Remplacer 'voiture' par 'offreDeLocation'

            // Sauvegarder dans la base de données
            $entityManager->persist($favoris);
            $entityManager->flush();

            $this->addFlash('success', 'L\'offre a été ajoutée à vos favoris !');
        }

        // Rediriger vers la liste des offres
        return $this->redirectToRoute('app_offre_list');
    }



    #[Route('/favoris', name: 'app_session_favoris')]
    public function afficherFavoris(SessionInterface $session, FavorisRepository $favorisRepository): Response
    {
        $user = $this->getUser();
        $favoris = [];

        // Si l'utilisateur est connecté
        if ($user) {
            // Récupérer les favoris depuis la base de données
            $favoris = $favorisRepository->findBy(['loueur' => $user]);
        } else {
            // Sinon, récupérer les favoris depuis la session
            $favorisIds = $session->get('favoris', []);
            if (!empty($favorisIds)) {
                // Vous pouvez récupérer les détails des offres à partir des IDs de la session
                $favoris = $favorisRepository->findBy(['id' => $favorisIds]);
            }
        }

        // Passer les favoris à la vue
        return $this->render('session/favoris.html.twig', [
            'favoris' => $favoris,
        ]);
    }









// Supprimer un favori spécifique
    #[Route('/remove-favori/{id}', name: 'remove_favoris')]
    public function removeFavorite(int $id, SessionInterface $session, FavorisRepository $favorisRepository, EntityManagerInterface $em): RedirectResponse
    {
        // Supprimer du tableau des favoris dans la session
        $favorites = $session->get('favoris', []);

        if (($key = array_search($id, $favorites)) !== false) {
            unset($favorites[$key]); // Supprimer l'ID du tableau
            $session->set('favoris', array_values($favorites)); // Réindexer les favoris
        }

        // Supprimer l'entrée dans la table Favoris en base de données
        $favori = $favorisRepository->findOneBy(['offreDeLocation' => $id, 'loueur' => $this->getUser()]);

        if ($favori) {
            $em->remove($favori); // Supprimer l'entrée de la base de données
            $em->flush(); // Appliquer les changements
            $this->addFlash('success', 'Le favori a été supprimé.');
        } else {
            $this->addFlash('error', 'Le favori n\'existe pas.');
        }

        // Redirection vers la page des favoris ou une autre page appropriée
        return $this->redirectToRoute('app_session_favoris');
    }


    // Vider la liste des favoris
    #[Route('/clear-favorites', name: 'clear_favorites')]
    public function clearFavorites(SessionInterface $session): Response
    {
        $session->remove('favorites');
        return new Response('Tous les favoris ont été supprimés !');
    }



}

