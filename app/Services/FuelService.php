<?php

namespace App\Services;

use App\Repositories\FuelRepository;

class FuelService
{
    protected $fuelRepository;

    public function __construct(FuelRepository $fuelRepository)
    {
        $this->fuelRepository = $fuelRepository;
    }

    public function getAllFuels()
    {
        return $this->fuelRepository->findAll();
    }
}
