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

    public function getStatus(): string
    {
        return $this->status;   
    }

    public function getStatusString(): string
    {
        return $this->status->value;   
    }
     
    public function getClass(): string
    {
        return $this->class;
    }
        
}
