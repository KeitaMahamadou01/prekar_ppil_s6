<?php

namespace App\Controller;

use App\Entity\Administrateur;
use App\Entity\OffreDeLocation;
use App\Form\OffreDeLocationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OffreDeLocationController extends AbstractController
{
    #[Route('/offre', name: 'app_offre_list')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $offres = $entityManager->getRepository(OffreDeLocation::class)->findAll();

        return $this->render('offre/index.html.twig', [
            'offres' => $offres,
        ]);
    }




    #[Route('/offre/new', name: 'app_offre_create')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $offre = new OffreDeLocation();

// Récupérer tous les administrateurs
        $administrateurs = $entityManager->getRepository(Administrateur::class)->findAll();

        // Si aucun administrateur n'existe, créer un administrateur par défaut
        if (count($administrateurs) === 0) {
            $administrateur = new Administrateur();
            $administrateur->setNomAdministrateur('admin_default')
                ->setPrenom('Administrateur')
                ->setEmail('admin@example.com')
                ->setPassword('$2y$10$92IXUN5sKth.d0ZXshh6SOhv/Jc5rRtM3lwrbZRLZ4fRpwWlXlS2q')  // Assurez-vous que le mot de passe est bien haché
                ->setRoles(['ROLE_ADMIN'])
                ->setSexe('M')
                ->setTelephone('0123456789');
            $entityManager->persist($administrateur);
            $entityManager->flush();
            $administrateurs[] = $administrateur; // Ajoutez l'administrateur créé à la liste
        }

        // Sélectionner un administrateur aléatoirement
        $randomAdmin = $administrateurs[array_rand($administrateurs)];
        $offre->setNomAdministrateur($randomAdmin); // Assigner l'administrateur aléatoire


        $form = $this->createForm(OffreDeLocationType::class, $offre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($offre);
            $entityManager->flush();

            return $this->redirectToRoute('app_offre_list'); // Rediriger vers la liste des offres
        }

        return $this->render('offre/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}

