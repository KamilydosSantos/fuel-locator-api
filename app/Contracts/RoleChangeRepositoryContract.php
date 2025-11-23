<?php

namespace App\Contracts;

use App\Models\RoleChangeRequest;
use Illuminate\Support\Collection;

interface RoleChangeRepositoryContract
{
    public function create(array $data): RoleChangeRequest;

    public function getPending(): Collection;

    public function findPendingByUserId(int $userId): ?RoleChangeRequest;

    public function findPendingById(int $id): ?RoleChangeRequest;

    public function approve(RoleChangeRequest $request): RoleChangeRequest;

    public function reject(RoleChangeRequest $request): RoleChangeRequest;
}
