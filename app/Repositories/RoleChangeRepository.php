<?php

namespace App\Repositories;

use App\Contracts\RoleChangeRepositoryContract;
use App\Models\RoleChangeRequest;
use Illuminate\Support\Collection;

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

    public function getPending(): Collection
    {
        return RoleChangeRequest::where('status_id', 1)
            ->with('user')
            ->get();
    }
}
