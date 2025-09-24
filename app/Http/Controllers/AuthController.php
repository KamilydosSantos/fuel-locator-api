<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\LoginUserRequest;
use Illuminate\Support\Facades\Auth;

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
        $credentials = $request->validated();
        $response = $this->userService->authenticate($credentials);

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
}
