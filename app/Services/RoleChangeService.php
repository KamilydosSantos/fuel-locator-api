<?php

namespace App\Services;

use App\Exceptions\RoleChangeRequestException;
use App\Jobs\SendRoleChangeRequestStatusEmail;
use App\Models\RoleChangeRequest;
use App\Models\User;
use App\Repositories\RoleChangeRepository;
use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Collection;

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

    public function getPendingRequests(): Collection
    {
        return $this->roleChangeRepository->getPending();
    }

    public function getPendingRequestForUser(int $userId): ?RoleChangeRequest
    {
        return $this->roleChangeRepository->findPendingByUserId($userId);
    }

    public function getPendingRequestById(int $id): ?RoleChangeRequest
    {
        return $this->roleChangeRepository->findPendingById($id);
    }

    public function approveRequest(int $id): ?RoleChangeRequest
    {
        $request = $this->roleChangeRepository->findPendingById($id);

        if (! $request) {
            return null;
        }

        $request = $this->roleChangeRepository->approve($request);

        SendRoleChangeRequestStatusEmail::dispatch($request, 'approved');

        return $request;
    }

    public function rejectRequest(int $id): ?RoleChangeRequest
    {
        $request = $this->roleChangeRepository->findPendingById($id);

        if (! $request) {
            return null;
        }

        $request = $this->roleChangeRepository->reject($request);

        SendRoleChangeRequestStatusEmail::dispatch($request, 'rejected');

        return $request;
    }

    private function canSubmitRequest(User $user): bool
    {
        return $user->roleChangeRequests()
            ->where('status_id', '!=', 3)
            ->doesntExist();
    }
}
