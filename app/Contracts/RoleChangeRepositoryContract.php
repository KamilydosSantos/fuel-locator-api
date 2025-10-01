<?php

namespace App\Contracts;

use App\Models\RoleChangeRequest;

interface RoleChangeRepositoryContract
{
    public function create(array $data): RoleChangeRequest;
}
