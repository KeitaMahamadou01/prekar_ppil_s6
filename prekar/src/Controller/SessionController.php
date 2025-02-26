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
    public function addToFavorites(OffreDeLocation $offre, SessionInterface $session, EntityManagerInterface $entityManager): RedirectResponse
    {
        $user = $this->getUser();

        // Vérifier si l'offre existe
        if (!$offre) {
            $this->addFlash('error', 'L\'offre n\'existe pas.');
            return $this->redirectToRoute('app_offre_list');
        }

        if ($user) {
            // Utilisateur connecté : enregistrer en base de données
            $favorisRepository = $entityManager->getRepository(Favoris::class);
            $existingFavoris = $favorisRepository->findOneBy([
                'loueur' => $user,
                'offreDeLocation' => $offre,
            ]);

            if ($existingFavoris) {
                $this->addFlash('info', 'Cette offre est déjà dans vos favoris.');
            } else {
                $favoris = new Favoris();
                $favoris->setLoueur($user);
                $favoris->setOffreDeLocation($offre);

                $entityManager->persist($favoris);
                $entityManager->flush();

                $this->addFlash('success', 'L\'offre a été ajoutée à vos favoris !');
            }
        } else {
            // Utilisateur non connecté : utiliser la session
            $favorisSession = $session->get('favoris', []);

            if (!in_array($offre->getId(), $favorisSession, true)) {
                $favorisSession[] = $offre->getId();
                $session->set('favoris', $favorisSession);
                $this->addFlash('success', 'L\'offre a été ajoutée à vos favoris (session temporaire).');
            } else {
                $this->addFlash('info', 'Cette offre est déjà dans vos favoris.');
            }


        }

        return $this->redirectToRoute('app_offre_list');
    }



    #[Route('/favoris', name: 'app_session_favoris')]
    public function afficherFavoris(SessionInterface $session, FavorisRepository $favorisRepository, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $favoris = [];
        $sessionFavoris = [];

        if ($user) {
            // Si l'utilisateur est connecté, récupérer ses favoris en base de données
            $favoris = $favorisRepository->findBy(['loueur' => $user]);
        }

        // Récupérer les favoris stockés en session (IDs des offres)
        $favorisIds = $session->get('favoris', []);

        if (!empty($favorisIds)) {
            // Récupérer les offres de location correspondant aux IDs en session
            $sessionFavoris = $entityManager->getRepository(OffreDeLocation::class)->findBy(['id' => $favorisIds]);
        }

        return $this->render('session/favoris.html.twig', [
            'favoris' => $favoris,           // Favoris enregistrés en base
            'sessionFavoris' => $sessionFavoris, // Favoris enregistrés en session
        ]);
    }

    // Supprimer un favori spécifique
    #[Route('/remove-favori/{id}', name: 'remove_favoris')]
    public function removeFavorite(int $id, SessionInterface $session, FavorisRepository $favorisRepository, EntityManagerInterface $em): RedirectResponse
    {
        $user = $this->getUser();

        if ($user) {
            // Utilisateur connecté : supprimer de la base de données
            $favori = $favorisRepository->findOneBy(['offreDeLocation' => $id, 'loueur' => $user]);

            if ($favori) {
                $em->remove($favori);
                $em->flush();
                $this->addFlash('success', 'Le favori a été supprimé.');
            } else {
                $this->addFlash('error', 'Le favori n\'existe pas.');
            }
        } else {
            // Utilisateur non connecté : supprimer de la session
            $favorites = $session->get('favoris', []);

            if (($key = array_search($id, $favorites)) !== false) {
                unset($favorites[$key]);
                $session->set('favoris', array_values($favorites)); // Réindexation
                $this->addFlash('success', 'Le favori a été supprimé de la session.');
            } else {
                $this->addFlash('error', 'Le favori n\'existe pas dans la session.');
            }
        }

        return $this->redirectToRoute('app_session_favoris');
    }






}

