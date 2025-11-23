<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

interface StationRepositoryContract
{
    public function getStationsByRadius(int $fuelId, float $lat, float $lng, float $radiusKm): Collection;

    public function findById(int $id);
}
