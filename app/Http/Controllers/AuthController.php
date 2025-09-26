<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\LoginUserRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function register(RegisterUserRequest $request)
    {
        $response = $this->userService->registerUser($request->validated());

        return response()->json([
            'message' => 'Usuário registrado com sucesso!',
            'token' => $response['token'],
        ]);
    }

    public function login(LoginUserRequest $request)
    {
        $response = $this->userService->authenticate($request->validated());

        return response()->json([
            'message' => 'Login bem-sucedido!',
            'token' => $response['token'],
        ]);
    }

    public function logout()
    {
        Auth::user()->tokens()->delete();

        return response()->json([
            'message' => 'Sessão encerrada com sucesso!',
        ]);
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
 
        $status = Password::sendResetLink(
            $request->only('email')
        );
    
        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => __($status)
            ], 200);
        }

        return response()->json([
            'message' => __($status),
            'errors' => ['email' => [__($status)]]
        ], 422);
    }
}
