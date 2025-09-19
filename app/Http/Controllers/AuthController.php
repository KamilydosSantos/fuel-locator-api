<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;
use App\Http\Requests\LoginUserRequest;

class AuthController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function register(Request $request)
    {
        try {
            $user = $this->userService->registerUser($request->all());
            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'message' => 'Usuário registrado com sucesso!',
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao registrar usuário: ' . $e->getMessage()], 400);
        }
    }

    public function login(LoginUserRequest $request)
    {
        try {
            $credentials = $request->validated();
            $response = $this->userService->authenticate($credentials);

            return response()->json([
                'message' => 'Login bem-sucedido!',
                'token' => $response['token'],
            ]);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Credenciais inválidas.'], 422);
        }
    }
}
