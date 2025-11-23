<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\FuelController;
use App\Http\Controllers\FuelPriceSuggestionController;
use App\Http\Controllers\RoleChangeController;
use App\Http\Controllers\StationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function () {
        return Auth::user();
    });
});

Route::post('/forgot-password', [AuthController::class, 'sendResetLink']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::middleware('auth:sanctum', 'role:2')->group(function () {
    Route::get('/role-requests/check', [RoleChangeController::class, 'checkPendingRequest']);
    Route::post('role-requests/submit', [RoleChangeController::class, 'submitRequest'])->name('role_requests.submit');
});

Route::middleware('auth:sanctum', 'role:3')->group(function () {
    Route::post('/fuel-price-suggestions', [FuelPriceSuggestionController::class, 'store']);
    Route::get('/fuel-price-suggestions', [FuelPriceSuggestionController::class, 'getByUser']);
    Route::get('/fuel-price-suggestions/user/{userId}/approved-count', [FuelPriceSuggestionController::class, 'approvedCountByUser']);
    Route::get('/fuel-price-suggestions/{suggestion}', [FuelPriceSuggestionController::class, 'show']);
    Route::patch('/fuel-price-suggestions/{suggestion}', [FuelPriceSuggestionController::class, 'update']);
    Route::delete('/fuel-price-suggestions/{suggestion}', [FuelPriceSuggestionController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:1'])->group(function () {
    Route::get('role-requests/pending', [RoleChangeController::class, 'listPendingRequests'])->name('role_requests.pending');
    Route::get('role-requests/pending/{id}', [RoleChangeController::class, 'showPendingRequest'])->name('role_requests.pending.show');
    Route::patch('role-requests/{id}/approve', [RoleChangeController::class, 'approveRequest'])->name('role_requests.approve');
    Route::patch('role-requests/{id}/reject', [RoleChangeController::class, 'rejectRequest'])->name('role_requests.reject');

    Route::get('/fuel-price-suggestions/pending/all', [FuelPriceSuggestionController::class, 'pendingAll']);
    Route::get('/fuel-price-suggestions/pending/{id}', [FuelPriceSuggestionController::class, 'show']);
    Route::patch('/fuel-price-suggestions/{id}/approve', [FuelPriceSuggestionController::class, 'approve']);
    Route::patch('/fuel-price-suggestions/{id}/reject', [FuelPriceSuggestionController::class, 'reject']);
});

Route::get('/stations/map', [StationController::class, 'index']);
Route::get('/stations/{id}', [StationController::class, 'show']);
Route::get('/fuels', [FuelController::class, 'index']);
Route::get('/cities', [CityController::class, 'index']);
