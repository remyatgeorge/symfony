<?php

namespace App\Repository;

use App\Model\StarshipStatusEnum;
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
            StarshipStatusEnum::IN_PROGRESS,
            'Garden'
            ),
            new Starships(
                2,
                'USS Espresso (NCC-1234-C)',
                'James T. Quick!',
                StarshipStatusEnum::COMPLETED,
                'Latte',
            ),
            new Starships(
                3,
                'USS Wanderlust (NCC-2024-W)',
                'Kathryn Journeyway',
                StarshipStatusEnum::WAITING,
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
