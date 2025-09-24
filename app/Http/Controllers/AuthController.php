<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\LoginUserRequest;

class AuthController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function register(RegisterUserRequest $request)
    {
        $user = $this->userService->registerUser($request->validated());
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Usuário registrado com sucesso!',
            'token' => $token,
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
}
