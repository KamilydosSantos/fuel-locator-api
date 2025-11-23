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
        return $this->model->where('status_id', 1)
            ->with('user')
            ->get();
    }

    public function findPendingByUserId(int $userId): ?RoleChangeRequest
    {
        return $this->model
            ->where('user_id', $userId)
            ->where('status_id', 1)
            ->latest()
            ->first();
    }

    public function findPendingById(int $id): ?RoleChangeRequest
    {
        return $this->model->where('status_id', 1)
            ->where('id', $id)
            ->with('user')
            ->first();
    }

    public function approve(RoleChangeRequest $request): RoleChangeRequest
    {
        $request->update(['status_id' => 2]);
        $request->user->update(['role_id' => 3]);

        return $request->refresh();
    }

    public function reject(RoleChangeRequest $request): RoleChangeRequest
    {
        $request->update(['status_id' => 3]);

        return $request->refresh();
    }
}
