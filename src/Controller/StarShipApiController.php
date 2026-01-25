<?php

namespace App\Controller;

use App\Repository\StarshipRepository;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Model\Starships;

#[Route("/api/starships/")]
class StarShipApiController extends AbstractController
{
    #[Route(path:"", methods: ['GET'])]
    public function getStarshipCollection(StarshipRepository $starshipRepository): Response
    {
        $starship = $starshipRepository->findAll();

        return $this->json($starship);
    }
    
    #[Route("{id<\d+>}", methods: ['GET'] )]
    public function get(int $id, StarshipRepository $starshipRepository): Response
    {
       $starship = $starshipRepository->find($id);
       if (!$starship) {
        throw $this->createNotFoundException('Starship not found');
        
        }
       return $this->json($starship);
    }


}