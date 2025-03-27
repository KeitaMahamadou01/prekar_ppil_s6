<?php

namespace App\Controller;

use App\Entity\Emprunteur;
use App\Entity\Loueur;
use App\Entity\OffreDeLocation;
use App\Entity\Permis;
use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdministrateurController extends AbstractController
{
    #[Route('/administrateur', name: 'app_administrateur')]
    public function index(): Response
    {
        return $this->render('administrateur/index.html.twig', [
        ]);
    }

    #[Route('/administrateur/permis', name: 'app_administrateur_permis')]
    public function permis(EntityManagerInterface $entityManager): Response
    {
        $permis = $entityManager->getRepository(Permis::class)->findAll();

        return $this->render('administrateur/permis.html.twig', [
            'a' => $permis,
        ]);
    }

    #[Route('/administrateur/utilisateurs', name: 'app_administrateur_utilisateurs')]
    public function utilisateurs(EntityManagerInterface $entityManager): Response
    {
        $allUsers = $entityManager->getRepository(Utilisateur::class)->findAll();
        $users = array_filter($allUsers, function (Utilisateur $user) {
            $roles = $user->getRoles();
            return !in_array('ROLE_ADMIN', $roles) && !in_array('ROLE_JURISTE', $roles);
        });

        return $this->render('administrateur/utilisateurs.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/administrateur/utilisateurs/{id}/ban', name:'app_administrateur_utilisateurs_ban')]
    public function ban(Utilisateur $user, EntityManagerInterface $entityManager): RedirectResponse
    {
        $user->setBan(true);

        if ($user instanceof Emprunteur) {
            foreach($user->getIdLocation() as $reservation) {
                $entityManager->remove($reservation);
            }
            foreach($user->getIdOffreDeLocation() as $offre) {
                $entityManager->remove($offre);
            }
            foreach($user->getFavoris() as $favori) {
                $entityManager->remove($favori);
            }
        }

        if ($user instanceof Loueur) {
            foreach($user->getIdVoiture() as $voiture) {
                $entityManager->remove($voiture);
            }
        }

        $entityManager->persist($user);
        $entityManager->flush();

        return $this->redirectToRoute('app_administrateur_utilisateurs');
    }

    #[Route('/administrateur/utilisateurs/{id}/deban', name:'app_administrateur_utilisateurs_deban')]
    public function deban(Utilisateur $user, EntityManagerInterface $entityManager): RedirectResponse
    {
        $user->setBan(false);

        $entityManager->persist($user);
        $entityManager->flush();

        return $this->redirectToRoute('app_administrateur_utilisateurs');
    }

    #[Route('/administrateur/permis/{id}/validation', name:'app_administrateur_permis_validation')]
    public function validation(Permis $permis, EntityManagerInterface $entityManager): RedirectResponse
    {
        $permis->setEtat('valide');

        $entityManager->persist($permis);
        $entityManager->flush();

        return $this->redirectToRoute('app_administrateur_permis');
    }
}
