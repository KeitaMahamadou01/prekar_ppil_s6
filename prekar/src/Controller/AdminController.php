<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/test_admin')]
class AdminController extends AbstractController
{
    #[Route('/create_admin', name: 'app_create_test_admin')]
    public function createTestAdmin(
        Request $request, 
        EntityManagerInterface $entityManager, 
        UtilisateurRepository $utilisateurRepository
    ): Response
    {
        // Vérifier si un admin existe déjà
        $admin = $utilisateurRepository->findOneByRoleAdmin();
        
        if ($admin) {
            return $this->render('messagerie/support.html.twig', [
                'email_support' => 'support@prekar.fr',
                'telephone_support' => '+33 1 23 45 67 89',
                'message' => 'Un administrateur existe déjà : ' . $admin->getNomUtilisateur()
            ]);
        }
        
        // On utilise un utilisateur existant pour le transformer en admin
        $user = $utilisateurRepository->findOneBy([], ['id' => 'ASC']);
        
        if (!$user) {
            return $this->render('messagerie/support.html.twig', [
                'email_support' => 'support@prekar.fr',
                'telephone_support' => '+33 1 23 45 67 89',
                'message' => 'Aucun utilisateur trouvé pour créer un administrateur'
            ]);
        }
        
        // Ajouter le rôle admin à l'utilisateur
        $user->setRoles(['ROLE_ADMIN']);
        $entityManager->persist($user);
        $entityManager->flush();
        
        return $this->render('messagerie/support.html.twig', [
            'email_support' => 'support@prekar.fr',
            'telephone_support' => '+33 1 23 45 67 89',
            'message' => 'L\'utilisateur ' . $user->getNomUtilisateur() . ' a été transformé en administrateur'
        ]);
    }
} 