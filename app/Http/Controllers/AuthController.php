<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request, UserService $userService)
    {
        try {
            $user = $userService->registerUser($request->all());
            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'message' => 'Usuário registrado com sucesso!',
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro ao registrar usuário: ' . $e->getMessage()], 400);
        }
    }
}
