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

        $roleChange = $this->roleChangeService->requestUpgrade(
            $user,
            $request->validated('phone'),
            $request->validated('cpf')
        );

        return response()->json([
            'message' => 'Solicitação enviada e aguardando aprovação.',
            'data' => $roleChange,
        ], 201);
    }

    public function listPendingRequests()
    {
        $requests = $this->roleChangeService->getPendingRequests();

        return response()->json([
            'data' => $requests,
        ]);
    }
}
