<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomePageController extends AbstractController
{
    #[Route('', name: 'app_home_page')]
    public function index(): Response
    {
        $user = $this->getUser();
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_administrateur');
        }
        if ($this->isGranted('ROLE_JURISTE')) {
            return $this->redirectToRoute('app_juriste');
        }
        if ($user instanceof Utilisateur) {
            if ($user->isBan()) {
                return $this->redirectToRoute("user_excluded");    
            }
        }
        return $this->render('home_page/index.html.twig', [
            'controller_name' => 'HomePageController',
            'isEmprunteur' => is_a($user, 'App\Entity\Emprunteur'),
            'isLoueur' => is_a($user, 'App\Entity\Loueur'),
            'user' => $user,
        ]);
    }
}
