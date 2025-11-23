<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

interface CityRepositoryContract
{
    public function searchByName(string $q): Collection;
}
