<?php

namespace App\Contracts;

use App\Models\FuelPrice;

interface FuelPriceRepositoryContract
{
    public function findByStationAndFuel(int $stationId, int $fuelId): ?FuelPrice;

    public function update(FuelPrice $fuelPrice, array $data): FuelPrice;
}
