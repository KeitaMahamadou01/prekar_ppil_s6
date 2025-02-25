<?php

namespace App\Controller;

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
            'offre' => $offres,
        ]);
    }


    #[Route('/offre/new', name: 'app_offre_create')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $offre = new OffreDeLocation();
        $form = $this->createForm(OffreDeLocationType::class, $offre);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($offre);
            $entityManager->flush();

            return $this->redirectToRoute('app_offre_list'); // Change en fonction de ton routing
        }

        return $this->render('offre/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
