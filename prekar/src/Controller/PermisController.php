<?php
namespace App\Controller;

use App\Entity\Permis;
use App\Form\PermisUploadType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class PermisController extends AbstractController
{
    #[Route('/profile/permis', name: 'app_permis_upload')]
    public function upload(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Vérifier que l'utilisateur est connecté
        $user = $this->getUser();
        if (!$user) {
            throw $this->createAccessDeniedException();
        }

        // Vérifier si l'utilisateur a déjà un permis enregistré
        $permis = $user->getNumPermis();
        if (!$permis) {
            $permis = new Permis();
            $permis->setNomUtilisateur($user);
            // Statut initial : en attente
            $permis->setEtat('en attente');
        }

        $form = $this->createForm(PermisUploadType::class, $permis);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Traitement de l'upload du fichier
            $photoFile = $form->get('photoFile')->getData();
            if ($photoFile) {
                // Récupérer le dossier de destination depuis la configuration
                $uploadsDir = $this->getParameter('permis_upload_directory');
                $newFilename = uniqid().'.'.$photoFile->guessExtension();
                try {
                    $photoFile->move($uploadsDir, $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload du fichier.');
                    return $this->redirectToRoute('app_permis_upload');
                }
                // Enregistrer le nom du fichier dans l'entity
                $permis->setPhoto($newFilename);
            }

            $entityManager->persist($permis);
            $entityManager->flush();

            $this->addFlash('success', 'Votre permis a été soumis pour validation.');
            return $this->redirectToRoute('app_page_profil_utilisateur');
        }

        return $this->render('permis/upload.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
