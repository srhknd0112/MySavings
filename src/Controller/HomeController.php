<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/Home/{name}', name: 'app_home', methods: ['GET'])]
    public function index(string $name = 'Sarah'): Response
    {
        return $this->render('home/index.html.twig', [
            'name' => $name,
        ]);
    }
}