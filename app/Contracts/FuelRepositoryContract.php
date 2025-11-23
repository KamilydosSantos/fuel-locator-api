<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

interface FuelRepositoryContract
{
    public function findAll(): Collection;
}
