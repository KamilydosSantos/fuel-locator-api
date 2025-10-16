<?php

namespace App\Contracts;

use App\Models\FuelPriceSuggestion;
use Illuminate\Support\Collection;

interface fuelPriceSuggestionRepositoryContract
{
    public function create(array $data): FuelPriceSuggestion;

    public function getPendingByUser(int $userId): Collection;
}
