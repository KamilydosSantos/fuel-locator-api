<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleChangeRequestFormRequest;
use App\Services\RoleChangeService;
use Illuminate\Support\Facades\Auth;

class RoleChangeController extends Controller
{
    protected $roleChangeService;

    public function __construct(RoleChangeService $roleChangeService)
    {
        $this->roleChangeService = $roleChangeService;
    }

    public function submitRequest(RoleChangeRequestFormRequest $request)
    {
        $user = Auth::user();

        $data = $request->validated();

        $roleChange = $this->roleChangeService->requestUpgrade(
            $user,
            $data['phone'],
            $data['cpf']
        );

        return response()->json([
            'message' => 'Request submitted and pending approval.',
            'data' => $roleChange,
        ], 201);
    }

    public function checkPendingRequest()
    {
        $user = Auth::user();

        $pendingRequest = $this->roleChangeService->getPendingRequestForUser($user->id);

        return response()->json([
            'hasPending' => $pendingRequest ? true : false,
        ]);
    }

    public function listPendingRequests()
    {
        $requests = $this->roleChangeService->getPendingRequests();

        return response()->json([
            'data' => $requests,
        ]);
    }

    public function showPendingRequest(int $id)
    {
        $request = $this->roleChangeService->getPendingRequestById($id);

        if (! $request) {
            return response()->json([
                'error' => 'Pending request not found.',
            ], 404);
        }

        return response()->json([
            'data' => $request,
        ]);
    }

    public function approveRequest(int $id)
    {
        $request = $this->roleChangeService->approveRequest($id);

        if (! $request) {
            return response()->json([
                'error' => 'Pending request not found.',
            ], 404);
        }

        return response()->json([
            'data' => $request,
        ]);
    }

    public function rejectRequest(int $id)
    {
        $request = $this->roleChangeService->rejectRequest($id);

        if (! $request) {
            return response()->json([
                'error' => 'Pending request not found.',
            ], 404);
        }

        return response()->json([
            'data' => $request,
        ]);
    }
}
