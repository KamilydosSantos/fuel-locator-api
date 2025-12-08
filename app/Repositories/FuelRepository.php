<?php

namespace App\Repositories;

use App\Contracts\FuelRepositoryContract;
use App\Models\Fuel;
use Illuminate\Support\Collection;

class FuelRepository implements FuelRepositoryContract
{
    protected $model;

    public function __construct(Fuel $model)
    {
        $this->model = $model;
    }

    public function findAll(): Collection
    {
        return $this->model
            ->orderBy('name')
            ->get();
    }
}
