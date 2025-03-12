<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class UserController extends AbstractController
{
    #[Route('/excluded', name: 'user_excluded')]
    public function excludedPage():Response
    {
        return $this->render('excluded.html.twig');
    }
}