<?php

namespace App\Repositories;

use App\Contracts\FuelPriceSuggestionRepositoryContract;
use App\Models\FuelPriceSuggestion;

class FuelPriceSuggestionRepository implements FuelPriceSuggestionRepositoryContract
{
    protected $model;

    public function __construct(FuelPriceSuggestion $model)
    {
        $this->model = $model;
    }

    public function create(array $data): FuelPriceSuggestion
    {
        return $this->model->create($data);
    }
}
