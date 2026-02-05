<?php

namespace App\Controller;

use App\Repository\StarshipRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_homepage')]
    public function homepage(StarshipRepository $starshipRepository): Response
    {
        $starships = $starshipRepository->findAll();
        $starShipCount =count($starships);



        return $this->render('main/homepage.html.twig', [
            'ships' => $starships,
             'myShip' => $starships[array_rand($starships)]
        ]);
    }
}
