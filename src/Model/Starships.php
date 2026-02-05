<?php

namespace App\Model;

class Starships
{
    public function __construct(
    private int $id,
    private string $name,
    private string $captain,
    private StarshipStatusEnum $status,
    private string $class)
    {
    }    
    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCaptain(): string
    {
        return $this->captain;
    }

    public function getStatus(): StarshipStatusEnum
    {
        return $this->status;   
    }

    public function getStatusString(): StarshipStatusEnum
    {
        return $this->status;   
    }
     
    public function getClass(): string
    {
        return $this->class;
    }
        
}
