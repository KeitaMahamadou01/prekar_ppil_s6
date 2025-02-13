<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PageProfilUtilisateurController extends AbstractController
{
    #[Route('/profile', name: 'app_page_profil_utilisateur')]
    public function index(): Response
    {
        return $this->render('page_profil_utilisateur/index.html.twig', [
            'controller_name' => 'PageProfilUtilisateurController',
        ]);
    }
}
