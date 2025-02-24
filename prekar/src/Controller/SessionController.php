<?php

namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
class SessionController extends AbstractController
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

    #[Route('/add-favorite/{id}', name: 'add_favorite')]
    public function addFavorite(int $id, SessionInterface $session): Response
    {
        $favorites = $session->get('favorites', []);

        if (!in_array($id, $favorites)) {
            $favorites[] = $id;
            $session->set('favorites', $favorites);
        }

        return new Response('Favori ajouté : ' . $id);
    }

    // Récupérer la liste des favoris
    #[Route('/get-favorites', name: 'get_favorites')]
    public function getFavorites(SessionInterface $session): Response
    {
        $favorites = $session->get('favorites', []);

        return new Response('Favoris : ' . implode(', ', $favorites));
    }

    // Supprimer un favori spécifique
    #[Route('/remove-favorite/{id}', name: 'remove_favorite')]
    public function removeFavorite(int $id, SessionInterface $session): Response
    {
        $favorites = $session->get('favorites', []);

        if (($key = array_search($id, $favorites)) !== false) {
            unset($favorites[$key]);
            $session->set('favorites', array_values($favorites));
        }

        return new Response('Favori supprimé : ' . $id);
    }

    // Vider la liste des favoris
    #[Route('/clear-favorites', name: 'clear_favorites')]
    public function clearFavorites(SessionInterface $session): Response
    {
        $session->remove('favorites');
        return new Response('Tous les favoris ont été supprimés !');
    }

}
