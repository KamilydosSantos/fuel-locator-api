<?php

namespace App\Services;

use App\Repositories\CityRepository;
use Illuminate\Support\Collection;

class CityService
{
    protected CityRepository $cityRepository;

    public function __construct(CityRepository $cityRepository)
    {
        $this->cityRepository = $cityRepository;
    }

    public function searchCities(string $query): Collection
    {
        return $this->cityRepository->searchByName($query);
    }
}
