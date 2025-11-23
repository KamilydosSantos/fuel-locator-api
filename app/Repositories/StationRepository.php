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

    public function getStationsByRadius(int $fuelId, float $lat, float $lng, float $radiusKm): Collection
    {
        $haversine = '(6371 * acos(cos(radians(?)) * cos(radians(addresses.latitude)) * cos(radians(addresses.longitude) - radians(?)) + sin(radians(?)) * sin(radians(addresses.latitude))))';

        return $this->model->with([
            'fuelPrices' => fn ($q) => $q->where('fuel_id', $fuelId)->where('is_valid', 1),
            'fuelPrices.fuel',
            'address',
            'address.city',
        ])
            ->join('addresses', 'stations.address_id', '=', 'addresses.id')
            ->whereHas('fuelPrices', fn ($q) => $q->where('fuel_id', $fuelId)->where('is_valid', 1))
            ->select('stations.*')
            ->whereRaw("$haversine <= ?", [$lat, $lng, $lat, $radiusKm])
            ->get();
    }

    public function findById(int $id)
    {
        return $this->model->with([
            'address',
            'address.city',
            'fuelPrices.fuel',
        ])->find($id);
    }
}
