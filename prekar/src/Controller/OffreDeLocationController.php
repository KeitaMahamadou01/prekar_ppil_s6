<?php

namespace App\Controller;

use App\Entity\Administrateur;
use App\Entity\OffreDeLocation;
use App\Entity\Photo;
use App\Entity\Voiture;
use App\Form\OffreDeLocationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class OffreDeLocationController extends AbstractController
{
    #[Route('/offre', name: 'app_offre_list')]
    public function index(EntityManagerInterface $entityManager, Request $request): Response
    {
        $qb = $entityManager->getRepository(OffreDeLocation::class)->createQueryBuilder('o');
    
        // Filtres
        if ($dateDebut = $request->query->get('dateDebut')) {
            $qb->andWhere('o.debutDispo >= :dateDebut')
               ->setParameter('dateDebut', new \DateTime($dateDebut));
        }
    
        if ($dateFin = $request->query->get('dateFin')) {
            $qb->andWhere('o.finDispo <= :dateFin')
               ->setParameter('dateFin', new \DateTime($dateFin));
        }
    
        if ($prixMin = $request->query->get('prixMin')) {
            $qb->andWhere('o.prixMin >= :prixMin')
               ->setParameter('prixMin', $prixMin);
        }

        if ($prixMax = $request->query->get('prixMax')) {
            $qb->andWhere('o.prixMin <= :prixMax')
               ->setParameter('prixMax', $prixMax);
        }
    
        // Tri
        switch ($request->query->get('tri')) {
            case 'prix_asc':
                $qb->orderBy('o.prixMin', 'ASC');
                break;
            case 'prix_desc':
                $qb->orderBy('o.prixMin', 'DESC');
                break;
            case 'date_asc':
                $qb->orderBy('o.debutDispo', 'ASC');
                break;
            case 'date_desc':
                $qb->orderBy('o.debutDispo', 'DESC');
                break;
        }
    
        $offres = $qb->getQuery()->getResult();
    
        $user = $this->getUser();
        return $this->render('offre/index.html.twig', [
            'offres' => $offres,
            'isEmprunteur' => is_a($user, 'App\Entity\Emprunteur'),
            'isLoueur' => is_a($user, 'App\Entity\Loueur'),
        ]);
    }

    #[Route('/offre/{id}/details', name: 'app_offre_details')]
    public function details(Request $request, EntityManagerInterface $entityManager, OffreDeLocation $offre): Response
    {
        return $this->render('offre/details.html.twig', [
            'offre' => $offre,
            'voiture' => $offre->getVoiture(),
        ]);
    }

    #[Route('/offre/new', name: 'app_offre_create')]
    public function new(
        UserPasswordHasherInterface $userPasswordHasher,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $offre = new OffreDeLocation();

        // Récupérer tous les administrateurs
        $administrateurs = $entityManager->getRepository(Administrateur::class)->findAll();

        // Si aucun administrateur n'existe, créer un administrateur par défaut
        if (count($administrateurs) === 0) {
            $administrateur = new Administrateur();
            $administrateur->setNomUtilisateur('admin_default')
                ->setPrenom('Administrateur')
                ->setEmail('admin@test.com')
                ->setPassword($userPasswordHasher->hashPassword($administrateur, "testtest"))
                ->setRoles(['ROLE_ADMIN'])
                ->setSexe('M')
                ->setTelephone('0123456789');
            $entityManager->persist($administrateur);
            $entityManager->flush();
            $administrateurs[] = $administrateur;
        }

        // Sélectionner un administrateur aléatoirement
        $randomAdmin = $administrateurs[array_rand($administrateurs)];
        $offre->setAdministrateur($randomAdmin);

        $form = $this->createForm(OffreDeLocationType::class, $offre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Valider et définir le prix final
            $prixFinal = $offre->getPrixMin();
            if ($prixFinal !== null && $prixFinal !== '') {
                $prixFinal = floatval($prixFinal);
                if ($prixFinal < 20.00) {
                    $this->addFlash('error', 'Le prix final ne peut pas être inférieur à 20 €.');
                    return $this->redirectToRoute('app_offre_create');
                }
                $offre->setPrixMin(number_format($prixFinal, 2, '.', ''));
            } else {
                $this->addFlash('error', 'Veuillez entrer un prix final.');
                return $this->redirectToRoute('app_offre_create');
            }

            // Gérer le fichier uploadé
            $photoFile = $form->get('photo')->getData();
            if ($photoFile) {
                // Générer un nom unique pour le fichier
                $newFilename = uniqid() . '.' . $photoFile->guessExtension();

                // Déplacer le fichier dans le répertoire public
                $photoFile->move(
                    $this->getParameter('photos_directory'), // Définir ce paramètre dans services.yaml
                    $newFilename
                );

                // Créer une nouvelle entité Photo
                $photo = new Photo();
                $photo->setChemin($newFilename);
                $photo->setIdOffreDeLocation($offre);

                // Persister la photo
                $entityManager->persist($photo);
            } else {
                $this->addFlash('error', 'Format photo incorrect');
            }

            $entityManager->persist($offre);
            $entityManager->flush();

            return $this->redirectToRoute('app_offre_list');
        }

        return $this->render('offre/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // src/Controller/OffreController.php
    private function calculerPrixPropose(Voiture $voiture): string
    {
        $prixBase = 50.00; // Prix de base en €/jour
        $anneeAjustement = 5.00; // € par année depuis 2010
        $kmDepreciation = 0.01; // € par km au-delà de 50 000 km
        $kmSeuil = 50000;
    
        // Récupérer l'année à partir de la date
        $anneeModele = $voiture->getAnneeMiseEnService();
        $annee = $anneeModele ? (int) $anneeModele->format('Y') : 2010; // Utiliser 2010 comme valeur par défaut si null
    
        // Récupérer le kilométrage
        $kilometrage = $voiture->getKilometrage() ?? 0; // Utiliser 0 si null
    
        $ajustementAnnee = ($annee - 2010) * $anneeAjustement;
        $ajustementKm = max(0, ($kilometrage - $kmSeuil) * $kmDepreciation);
    
        $prixPropose = $prixBase + $ajustementAnnee - $ajustementKm;
        return number_format(max(20.00, $prixPropose), 2, '.', ''); // Minimum 20 €/jour
    }

    // src/Controller/OffreController.php
    #[Route('/offre/estimate-prix/{id}', name: 'app_offre_estimate_prix', methods: ['GET'])]
    public function estimatePrix(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $voiture = $entityManager->getRepository(Voiture::class)->find($id);
    
        if (!$voiture) {
            return new JsonResponse(['error' => 'Voiture non trouvée'], 404);
        }
    
        $prixEstime = $this->calculerPrixPropose($voiture);
        return new JsonResponse(['prix' => $prixEstime]);
    }

    #[Route('/offre/{id}/edit', name: 'app_offre_edit')]
    public function edit(UserPasswordHasherInterface $userPasswordHasher, Request $request, EntityManagerInterface $entityManager, OffreDeLocation $offre): Response
    {
        // Récupérer tous les administrateurs
        $administrateurs = $entityManager->getRepository(Administrateur::class)->findAll();

        // Si aucun administrateur n'existe, créer un administrateur par défaut
        if (count($administrateurs) === 0) {
            $administrateur = new Administrateur();
            $administrateur->setNomUtilisateur('admin_default')
                ->setPrenom('Administrateur')
                ->setEmail('admin@test.com')
                ->setPassword($userPasswordHasher->hashPassword($administrateur, "testtest"))  // Assurez-vous que le mot de passe est bien haché
                ->setRoles(['ROLE_ADMIN'])
                ->setSexe('M')
                ->setTelephone('0123456789');
            $entityManager->persist($administrateur);
            $entityManager->flush();
            $administrateurs[] = $administrateur; // Ajoutez l'administrateur créé à la liste
        }

        // Sélectionner un administrateur aléatoirement
        $randomAdmin = $administrateurs[array_rand($administrateurs)];
        $offre->setAdministrateur($randomAdmin); // Assigner l'administrateur aléatoire

        $form = $this->createForm(OffreDeLocationType::class, $offre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Valider et définir le prix final
            $prixFinal = $offre->getPrixMin();
            if ($prixFinal !== null && $prixFinal !== '') {
                $prixFinal = floatval($prixFinal);
                if ($prixFinal < 20.00) {
                    $this->addFlash('error', 'Le prix final ne peut pas être inférieur à 20 €.');
                    return $this->redirectToRoute('app_offre_create');
                }
                $offre->setPrixMin(number_format($prixFinal, 2, '.', ''));
            } else {
                $this->addFlash('error', 'Veuillez entrer un prix final.');
                return $this->redirectToRoute('app_offre_create');
            }

            $entityManager->persist($offre);
            $entityManager->flush(); // Pas besoin de persist si l'entité existe déjà

            return $this->redirectToRoute('app_offre_list'); // Rediriger vers la liste des offres
        }

        return $this->render('offre/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/offre/{id}/delete', name:'app_offre_delete')]
    public function delete(OffreDeLocation $offre, EntityManagerInterface $entityManager): RedirectResponse
    {
        // Supprimer l'offre
        $entityManager->remove($offre);
        $entityManager->flush();

        // Ajouter un message flash pour indiquer que l'offre a été supprimée
        $this->addFlash('success', 'L\'offre a été supprimée avec succès.');

        // Rediriger vers la liste des offres
        return $this->redirectToRoute('app_offre_list');
    }

    #[Route('/offre/{id}/add-to-favorites', name:'app_offre_add_to_favorites')]
    public function addToFavorites(OffreDeLocation $offre, EntityManagerInterface $entityManager): RedirectResponse
    {
        // Vérifiez si l'utilisateur est connecté
        $user = $this->getUser();
        if (!$user instanceof Loueur) {
            $this->addFlash('error', 'Vous devez être connecté en tant que loueur pour ajouter un favori.');
            return $this->redirectToRoute('app_login');
        }

        // Créez un nouvel objet Favoris et associez-le à l'utilisateur et à l'offre
        $favori = new Favoris();
        $favori->setLoueur($user);
        $favori->setVoiture($offre->getVoiture());  // Ici vous associez la voiture de l'offre aux favoris

        // Persistez l'entité Favoris
        $entityManager->persist($favori);
        $entityManager->flush();

        // Redirigez l'utilisateur vers la page de la liste des offres avec un message de confirmation
        $this->addFlash('success', 'L\'offre a été ajoutée à vos favoris !');
        return $this->redirectToRoute('app_offre_list');  // Remplacez 'app_offre_list' par la route correspondant à la liste des offres
    }
}

