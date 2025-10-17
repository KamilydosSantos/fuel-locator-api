<?php

namespace App\Repositories;

use App\Contracts\FuelPriceRepositoryContract;
use App\Models\FuelPrice;

class FuelPriceRepository implements FuelPriceRepositoryContract
{
    protected $model;

    public function __construct(FuelPrice $model)
    {
        $this->model = $model;
    }

    public function findByStationAndFuel(int $stationId, int $fuelId): ?FuelPrice
    {
        return $this->model->where('station_id', $stationId)
            ->where('fuel_id', $fuelId)
            ->first();
    }

    public function update(FuelPrice $fuelPrice, array $data): FuelPrice
    {
        $fuelPrice->update($data);

        return $fuelPrice;
    }
}
