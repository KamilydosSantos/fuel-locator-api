<?php

use Illuminate\Support\Facades\Mail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/reset-password/{token}', function (string $token): JsonResponse {
    return response()->json([
        'message' => 'Endpoint de Redefinição de Senha. Aguardando a implementação do formulário no front-end.',
        'token' => $token
    ], 200);
})->middleware('guest')->name('password.reset');
