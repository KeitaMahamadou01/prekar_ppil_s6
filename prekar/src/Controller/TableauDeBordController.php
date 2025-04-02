<?php

namespace App\Controller;

use App\Entity\Emprunteur;
use App\Entity\Location;
use App\Entity\Loueur;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\SecurityBundle\Security;

final class TableauDeBordController extends AbstractController
{
    #[Route('/tableau/de/bord', name: 'app_tableau_de_bord')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function index(Security $security, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_administrateur');
        }
        if ($this->isGranted('ROLE_JURISTE')) {
            return $this->redirectToRoute('app_juriste');
        }
        if($user instanceof Emprunteur){
            $reservationsEnCours = $entityManager->getRepository(Location::class)->findBy(['nom_Utilisateur' => $user, 'terminer' => false]);
            $reservationsTerminer = $entityManager->getRepository(Location::class)->findBy(['nom_Utilisateur' => $user, 'terminer' => true]);
            return $this->render('tableau_de_bord/index.html.twig', [
                'user' => $user,
                'isEmprunteur' => is_a($user, 'App\Entity\Emprunteur'),
                'isLoueur' => is_a($user, 'App\Entity\Loueur'),
                'favoris' => $user->getIdOffreDeLocation(),
                'reservationsEnCours' => $reservationsEnCours,
                'reservationsTerminer' => $reservationsTerminer,
                'avis' => $user->getAvis(),
            ]);
        } 
        if($user instanceof Loueur){
            return $this->render('tableau_de_bord/index.html.twig', [
                'user' => $user,
                'isEmprunteur' => is_a($user, 'App\Entity\Emprunteur'),
                'isLoueur' => is_a($user, 'App\Entity\Loueur'),
                'voitures' => $user->getIdVoiture(),
                'avis' => $user->getAvis(),
            ]);
        } 
    }

    #[Route('/tableau/de/bord/retirer_solde', name: 'app_tableau_de_bord_retirer_solde')]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function retirer_solde(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if($user instanceof Loueur){
            $user->setMontant(0);
            $entityManager->persist($user);
            $entityManager->flush();
            $this->addFlash('success', 'Votre solde a bien été envoyé.');
            return $this->redirectToRoute('app_tableau_de_bord');
        } 
        return $this->redirectToRoute('app_tableau_de_bord');

    }
}
