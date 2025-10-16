<?php

namespace App\Contracts;

use App\Models\FuelPriceSuggestion;

interface fuelPriceSuggestionRepositoryContract
{
    public function create(array $data): FuelPriceSuggestion;
}
