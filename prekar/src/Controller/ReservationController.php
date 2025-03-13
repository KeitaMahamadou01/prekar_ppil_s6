<?php

namespace App\Controller;

use App\Entity\Administrateur;
use App\Entity\Avis;
use App\Entity\Juriste;
use App\Entity\Location;
use App\Entity\Loueur;
use App\Entity\OffreDeLocation;
use App\Entity\Emprunteur;
use App\Form\AvisType;
use App\Form\LocationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ReservationController extends AbstractController
{
    #[Route('/reservation', name: 'reservation_index', methods: ['GET'])]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        // Récupérer uniquement les locations associées à l'utilisateur connecté
        $locations = $entityManager->getRepository(Location::class)->findBy(['nom_Utilisateur' => $user]);

        return $this->render('reservation/index.html.twig', [
            'locations' => $locations,
            'isEmprunteur' => $user instanceof Emprunteur,
            'isLoueur' => $user instanceof Loueur,
        ]);
    }



    #[Route('/reservation/new/{id}', name: 'reservation_new', methods: ['GET', 'POST'])]
    public function new(int $id, Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if (!$user || !($user instanceof Emprunteur)) {
            $this->addFlash('error', 'Offre introuvable.');
            $entityManager->flush(); // Pas besoin de persist si l'entité existe déjà

            return $this->redirectToRoute('app_login'); // Rediriger vers la liste des offres
        }
        $location = new Location();

        // Récupération de l'offre grâce à l'ID passé dans l'URL
        $offre = $entityManager->getRepository(OffreDeLocation::class)->find($id);
        if (!$offre) {
            $this->addFlash('error', 'Offre introuvable.');
            return $this->redirectToRoute('app_offre_list');
        }


        // Si vous souhaitez utiliser le formulaire pour gérer l'association,
        // vous pouvez initialiser l'entité Location avec l'offre sélectionnée
        $location->setIdOffreDeLocation($offre);
        $location->setNomAdministrateur($offre->getNomAdministrateur());
        $location->setTarif($offre->getPrixMin());
        $location->setLitige(false);
        $location->setNomUtilisateur($user);
        $juristes = $entityManager->getRepository(Juriste::class)->findAll();

        // Si aucun juriste n'existe, créer un juriste par défaut
        if (count($juristes) === 0) {
            $juriste = new Juriste();
            $juriste->setNomJuriste('juriste_default')
                ->setPrenom('Juriste')
                ->setEmail('juriste@example.com')
                ->setPassword('$2y$10$92IXUN5sKth.d0ZXshh6SOhv/Jc5rRtM3lwrbZRLZ4fRpwWlXlS2q')  // Assurez-vous que le mot de passe est bien haché
                ->setRoles(['ROLE_JURISTE'])
                ->setSexe('M')
                ->setTelephone('0123456789')
                ->setAdresse("Univ");
            $entityManager->persist($juriste);
            $entityManager->flush();
            $juristes[] = $juriste; // Ajoutez le juriste créé à la liste
        }
        $randomJuriste = $juristes[array_rand($juristes)];
        $location->setNomJuriste($randomJuriste);

        $form = $this->createForm(LocationType::class, $location);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Ici, le formulaire gère déjà l'association de l'emprunteur via le champ « nom_Utilisateur »
            $entityManager->persist($location);
            $entityManager->flush();

            return $this->redirectToRoute('reservation_paiement');
        }


        return $this->render('reservation/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/reservation/delete/{id}', name: 'reservation_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $entityManager): Response
    {
        $location = $entityManager->getRepository(Location::class)->find($id);
        $user = $this->getUser();

        if (!$location || $location->getNomUtilisateur() !== $user) {
            $this->addFlash('error', 'Accès refusé.');
            return $this->redirectToRoute('reservation_index');
        }

        $entityManager->remove($location);
        $entityManager->flush();

        $this->addFlash('success', 'Réservation supprimée avec succès.');
        return $this->redirectToRoute('reservation_index');
    }

    #[Route('/reservation/end/{id}', name: 'reservation_end', methods: ['GET', 'POST'])]
    public function fin(int $id, EntityManagerInterface $entityManager, Request $request): Response
    {
        $location = $entityManager->getRepository(Location::class)->find($id);
        $user = $this->getUser();

        if (!$location || $location->getNomUtilisateur() !== $user) {
            $this->addFlash('error', 'Accès refusé.');
            return $this->redirectToRoute('reservation_index');
        }

        $entityManager->remove($location);
        $entityManager->flush();

        $avis = new Avis();
        $avis->setUtilisateur($user);

        $form = $this->createForm(AvisType::class, $avis);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $note = $avis->getNote();
            if ($note < 1 || $note > 5) {
                $this->addFlash('error', 'La note doit être comprise entre 1 et 5.');
                return $this->redirectToRoute('reservation_end', ['id' => $id]);
            }

            $entityManager->persist($avis);
            $entityManager->flush();

            $this->addFlash('success', 'Votre avis a été enregistré avec succès.');
            return $this->redirectToRoute('app_home_page'); // Rediriger vers la liste des offres
        }

        return $this->render('reservation/avis.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/reservation/paiement', name: 'reservation_paiement', methods: ['GET', 'POST'])]
    public function paiement(EntityManagerInterface $entityManager): Response
    {
        return $this->render('reservation/paiement.html.twig');
    }

}
