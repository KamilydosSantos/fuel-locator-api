<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

interface StationRepositoryContract
{
    public function getStationsInBoundsWithFuel(int $fuelId, array $bounds): Collection;
}
