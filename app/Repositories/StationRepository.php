<?php

namespace App\Repositories;

use App\Contracts\StationRepositoryContract;
use App\Models\Station;
use Illuminate\Support\Collection;

class StationRepository implements StationRepositoryContract
{
    protected $model;

    public function __construct(Station $model)
    {
        $this->model = $model;
    }

    public function getStationsInBoundsWithFuel(int $fuelId, array $bounds): Collection
    {
        return $this->model->with([
            'fuelPrices' => function ($query) use ($fuelId) {
                $query->where('fuel_id', $fuelId)
                    ->where('is_valid', 1);
            },
            'fuelPrices.fuel',
            'address',
        ])
            ->whereHas('fuelPrices', function ($query) use ($fuelId) {
                $query->where('fuel_id', $fuelId)
                    ->where('is_valid', 1);
            })
            ->whereHas('address', function ($query) use ($bounds) {
                $query->whereBetween('latitude', [$bounds['south'], $bounds['north']])
                    ->whereBetween('longitude', [$bounds['west'], $bounds['east']]);
            })
            ->get();
    }
}
