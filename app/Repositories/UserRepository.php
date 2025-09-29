<?php

namespace App\Repositories;

use App\Contracts\UserRepositoryContract;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserRepositoryContract
{
    public function create(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'] ?? null,
            'cpf' => $data['cpf'] ?? null,
            'role_id' => $data['role_id'],
        ]);
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }
}
