<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\ModifierProfilType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\User\UserInterface;


final class ModificationProfilController extends AbstractController
{
    #[Route('/modification/profil', name: 'app_modification_profil')]
    public function modifierProfil(Request $request, EntityManagerInterface $entityManager, UserInterface $user): Response
    {
        $form = $this->createForm(ModifierProfilType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Profil mis à jour avec succès !');

            return $this->redirectToRoute('app_page_profil_utilisateur');
        }

        return $this->render('modification_profil/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
