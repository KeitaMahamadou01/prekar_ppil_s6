<?php

namespace App\Controller;

use App\Entity\Avis;
use App\Entity\Juriste;
use App\Entity\Litige;
use App\Entity\Location;
use App\Entity\Utilisateur;
use App\Form\AvisType;
use App\Form\LitigeType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LitigeController extends AbstractController
{
    #[Route('/litige', name: 'app_litige')]
    public function index(): Response
    {
        return $this->render('litige/index.html.twig', [
            'controller_name' => 'LitigeController',
        ]);
    }
    #[Route('/reservation/litige/{id}', name: 'reservation_litige', methods: ['GET', 'POST'])]
    public function signalerLitige(int $id, EntityManagerInterface $entityManager, Request $request): Response
    {
        // Récupérer la location concernée
        $location = $entityManager->getRepository(Location::class)->find($id);
        $user = $this->getUser();

        // Vérifier que la location existe et que l'utilisateur est bien le propriétaire
        if (!$location || $location->getNomUtilisateur() !== $user) {
            $this->addFlash('error', 'Accès refusé.');
            return $this->redirectToRoute('reservation_index');
        }

        // Création de l'entité Litige et génération du formulaire
        $litige = new Litige();
        $litige->setLocation($location);
        $form = $this->createForm(LitigeType::class, $litige);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Ici, tu peux décider d'associer également le litige à la location si nécessaire
            // $litige->addLocation($location);

            // Récupérer un juriste (par exemple le premier trouvé) pour traiter le litige
            $juriste = $entityManager->getRepository(Juriste::class)->findOneBy([]);
            if (!$juriste) {
                $this->addFlash('error', 'Aucun juriste disponible pour le moment.');
                return $this->redirectToRoute('reservation_index');
            }

            // Associer le litige au juriste
            $litige->setJuriste($juriste);
            $location->setLitige(true);

            // Persister le litige en base
            $entityManager->persist($litige);
            $entityManager->flush();

            $this->addFlash('success', 'Litige signalé avec succès.');
            return $this->redirectToRoute('reservation_index');
        }

        return $this->render('litige/signaler.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/reservation/litige/detail/{id}', name: 'app_litige_details', methods: ['GET', 'POST'])]
    public function detailsLitige(int $id, EntityManagerInterface $entityManager, Request $request): Response
    {
        $litige = $entityManager->getRepository(Litige::class)->find($id);
        $user = $this->getUser();
        $location=$litige->getLocation();
        if (!$litige || !$location) {
            throw $this->createNotFoundException("Litige ou location introuvable.");
        }
        $offre = $location->getIdOffreDeLocation();
        if (!$offre) {
            throw $this->createNotFoundException("Offre de location introuvable.");
        }
        $voiture = $offre->getVoiture();
        if (!$voiture) {
            throw $this->createNotFoundException("Voiture introuvable.");
        }
        $loueur = $voiture->getNomUtilisateur();
        //$loueurUser=$entityManager->getRepository(Utilisateur::class)->find($loueur->getId());
        $emprunteur=$location->getNomUtilisateur();
        //$loueur = $entityManager->getRepository(Utilisateur::class)->find($loueur);
        //$emprunteur = $entityManager->getRepository(Utilisateur::class)->find($emprunteur);

        return $this->render('litige/details.html.twig', [
            'loueur' => $loueur,
            'emprunteur' => $emprunteur,
            'details' => $litige->getTexteExplicatif(),
        ]);
    }
    #[Route('/reservation/litige/valider/{id}', name: 'app_litige_Valider', methods: ['GET', 'POST'])]
    public function validerLitige(int $id, EntityManagerInterface $entityManager, Request $request): Response
    {
        $litigev = $entityManager->getRepository(Litige::class)->find($id);
        $litigev->setRegler(true);
        $entityManager->persist($litigev);
        $entityManager->flush();
        $litiges = $entityManager->getRepository(Litige::class)->findAll();
        $litigesEnCours = [];
        foreach ($litiges as $litige) {
            if (!$litige->isRegler()) {
                $litigesEnCours[] = $litige;
            }
        }
        return $this->render('juriste/encours.html.twig', [
            'litiges' => $litigesEnCours,
        ]);
    }
}
