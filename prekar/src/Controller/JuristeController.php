<?php

namespace App\Controller;

use App\Entity\Litige;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JuristeController extends AbstractController
{
    #[Route('/juriste', name: 'app_juriste')]
    public function index(): Response
    {
        return $this->render('juriste/index.html.twig', [
            'controller_name' => 'JuristeController',
        ]);
    }
    #[Route('/juriste/litigeEnCours', name: 'app_Litige_En_Cours_list', methods: ['GET', 'POST'])]
    public function listeLitigeEnCours(EntityManagerInterface $entityManager)
    {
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
    #[Route('/juriste/litigeRegler', name: 'app_Litige_finie_list', methods: ['GET', 'POST'])]
    public function listeLitigeEnCoursRegler(EntityManagerInterface $entityManager)
    {
        $litiges = $entityManager->getRepository(Litige::class)->findAll();
        $litigesRegler = [];
        foreach ($litiges as $litige) {
            if ($litige->isRegler()) {
                $litigesRegler[] = $litige;
            }
        }
        return $this->render('juriste/regler.html.twig', [
            'litiges' => $litigesRegler,
        ]);

    }
}
