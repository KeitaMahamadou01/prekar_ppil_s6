<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\SecurityBundle\Security;

final class PageProfilUtilisateurController extends AbstractController
{
    #[Route('/profile', name: 'app_page_profil_utilisateur')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function index(): Response
{
    $utilisateur = $this->getUser();

    if (!$utilisateur) {
        throw $this->createNotFoundException("Aucun utilisateur connecté.");
    }

    return $this->render('page_profil_utilisateur/index.html.twig', ['utilisateur' => $utilisateur, ]);
}

}
