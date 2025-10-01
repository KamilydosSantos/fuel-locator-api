<?php

namespace App\Repositories;

use App\Contracts\RoleChangeRepositoryContract;
use App\Models\RoleChangeRequest;

class RoleChangeRepository implements RoleChangeRepositoryContract
{
    protected $model;

    public function __construct(RoleChangeRequest $model)
    {
        $this->model = $model;
    }

    public function create(array $data): RoleChangeRequest
    {
        return $this->model->create($data);
    }
}
