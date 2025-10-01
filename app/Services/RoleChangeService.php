<?php

namespace App\Services;

use App\Exceptions\RoleChangeRequestException;
use App\Models\RoleChangeRequest;
use App\Models\User;
use App\Repositories\RoleChangeRepository;
use App\Repositories\UserRepository;

class RoleChangeService
{
    protected $roleChangeRepository;

    protected $userRepository;

    public function __construct(RoleChangeRepository $roleChangeRepository, UserRepository $userRepository)
    {
        $this->roleChangeRepository = $roleChangeRepository;
        $this->userRepository = $userRepository;
    }

    public function requestUpgrade(User $user, string $phone, string $cpf): RoleChangeRequest
    {
        if (! $this->canSubmitRequest($user)) {
            throw new RoleChangeRequestException('Você já possui uma solicitação em andamento ou seu perfil já foi aprovado.');
        }

        return $this->roleChangeRepository->create([
            'user_id' => $user->id,
            'phone' => $phone,
            'cpf' => $cpf,
            'status_id' => 1,
        ]);
    }

    public function getPendingRequests()
    {
        return $this->roleChangeRepository->getPending();
    }

    private function canSubmitRequest(User $user): bool
    {
        return $user->roleChangeRequests()
            ->where('status_id', '!=', 3)
            ->doesntExist();
    }
}
