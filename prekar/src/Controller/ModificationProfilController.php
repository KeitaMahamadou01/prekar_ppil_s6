<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\ModifierProfilType;
use App\Form\ModifierPasswordType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class ModificationProfilController extends AbstractController
{
    #[Route('/modification/profil', name: 'app_modification_profil')]
    public function modifierProfil(
        Request $request, 
        EntityManagerInterface $entityManager, 
        UserInterface $user,
        SluggerInterface $slugger
    ): Response
    {
        $form = $this->createForm(ModifierProfilType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion de la photo de profil
            $photoFile = $form->get('photoProfil')->getData();
            
            if ($photoFile) {
                $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photoFile->guessExtension();
                
                try {
                    $photoFile->move(
                        $this->getParameter('photos_directory'),
                        $newFilename
                    );
                    
                    // Mettre à jour l'entité Utilisateur avec le nom du fichier
                    $user->setPhotoProfilFilename($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Une erreur est survenue lors du téléchargement de la photo');
                }
            }
            
            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Profil mis à jour avec succès !');

            return $this->redirectToRoute('app_page_profil_utilisateur');
        }

        // Formulaire de modification du mot de passe
        $passwordForm = $this->createForm(ModifierPasswordType::class);

        return $this->render('modification_profil/index.html.twig', [
            'form' => $form->createView(),
            'passwordForm' => $passwordForm->createView(),
        ]);
    }
    
    #[Route('/modification/password', name: 'app_modification_password')]
    public function modifierPassword(
        Request $request, 
        EntityManagerInterface $entityManager, 
        UserInterface $user,
        UserPasswordHasherInterface $passwordHasher
    ): Response
    {
        $passwordForm = $this->createForm(ModifierPasswordType::class);
        $passwordForm->handleRequest($request);

        if ($passwordForm->isSubmitted() && $passwordForm->isValid()) {
            // Vérifier l'ancien mot de passe
            $oldPassword = $passwordForm->get('oldPassword')->getData();
            
            if (!$passwordHasher->isPasswordValid($user, $oldPassword)) {
                $this->addFlash('error', 'Le mot de passe actuel est incorrect');
                return $this->redirectToRoute('app_modification_profil');
            }
            
            // Hasher et définir le nouveau mot de passe
            $newPassword = $passwordForm->get('newPassword')->getData();
            $hashedPassword = $passwordHasher->hashPassword($user, $newPassword);
            $user->setPassword($hashedPassword);
            
            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Mot de passe mis à jour avec succès !');

            return $this->redirectToRoute('app_page_profil_utilisateur');
        }

        // Si le formulaire n'est pas soumis ou pas valide, rediriger vers la page de modification du profil
        return $this->redirectToRoute('app_modification_profil');
    }
}
