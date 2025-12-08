<?php

namespace App\Repositories;

use App\Contracts\CityRepositoryContract;
use App\Models\City;
use Illuminate\Support\Collection;

class CityRepository implements CityRepositoryContract
{
    protected City $model;

    public function __construct(City $model)
    {
        $this->model = $model;
    }

    public function searchByName(string $q): Collection
    {
        return $this->model->where('name', 'like', "%{$q}%")
            ->select('id', 'name', 'state', 'latitude as lat', 'longitude as lng')
            ->limit(5)
            ->get();
    }
}
