<?php

namespace App\Repository;

use Psr\Log\LoggerInterface;
use App\Model\Starships;

class StarshipRepository
{
    public function __construct(private LoggerInterface $logger)
    {

    }

    public function findAll(): array
    {
        $this->logger->info("Starships recieved in Repo");

        return [
            new Starships(
            1,  
            'USS LeafyCruiser (NCC-0001)',
            'Jean-Luc Pickles',
            'taken over by Q',
            'Garden'
            ),
            new Starships(
                2,
                'USS Espresso (NCC-1234-C)',
                'James T. Quick!',
                'repaired',
                'Latte',
            ),
            new Starships(
                3,
                'USS Wanderlust (NCC-2024-W)',
                'Kathryn Journeyway',
                'under construction',
                'Delta Tourist'
            )];
    }
    public function find(int $id): ?Starships
    {
        foreach ($this->findAll() as $starship) {
            if ($starship->getId() === $id) {
                return $starship;
            }
        }
        return null;

    }

}
