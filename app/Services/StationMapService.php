<?php

namespace App\Services;

use App\Repositories\StationRepository;
use Illuminate\Support\Facades\Cache;

class StationMapService
{
    protected StationRepository $stationRepository;

    public function __construct(StationRepository $stationRepository)
    {
        $this->stationRepository = $stationRepository;
    }

    public function getStationsInBounds(int $fuelId, array $bounds, int $zoom)
    {
        if ($zoom < 13) {
            return [];
        }

        $cacheKey = "stations:{$fuelId}:zoom{$zoom}:".md5(json_encode($bounds));

        return Cache::store('redis')->remember($cacheKey, now()->addMinutes(5), function () use ($fuelId, $bounds) {
            return $this->stationRepository->getStationsInBoundsWithFuel($fuelId, $bounds);
        });
    }
}
