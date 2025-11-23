<?php

namespace App\Services;

use App\Contracts\StationRepositoryContract;
use Exception;
use Illuminate\Support\Facades\Cache;

class StationService
{
    protected StationRepositoryContract $stations;

    public function __construct(StationRepositoryContract $stations)
    {
        $this->stations = $stations;
    }

    public function getStationsByRadius(int $fuelId, float $lat, float $lng, float $radiusKm)
    {
        $cacheKey = "stations:{$fuelId}:{$lat}:{$lng}:{$radiusKm}";

        return Cache::store('redis')->remember(
            $cacheKey,
            now()->addMinutes(5),
            fn () => $this->stations->getStationsByRadius($fuelId, $lat, $lng, $radiusKm)
        );
    }

    public function getStationById(int $id)
    {
        $station = $this->stations->findById($id);

        if (! $station) {
            throw new Exception('Station not found.', 404);
        }

        return $station;
    }
}
