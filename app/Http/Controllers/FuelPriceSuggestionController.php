<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFuelPriceSuggestionRequest;
use App\Http\Requests\UpdateFuelPriceSuggestionRequest;
use App\Models\FuelPriceSuggestion;
use App\Services\FuelPriceSuggestionService;
use Illuminate\Http\JsonResponse;

class FuelPriceSuggestionController extends Controller
{
    protected FuelPriceSuggestionService $fuelPriceSuggestionService;

    public function __construct(FuelPriceSuggestionService $fuelPriceSuggestionService)
    {
        $this->fuelPriceSuggestionService = $fuelPriceSuggestionService;
    }

    public function store(StoreFuelPriceSuggestionRequest $request): JsonResponse
    {
        $data = $request->validated();
        $photo = $request->file('photo');

        $suggestion = $this->fuelPriceSuggestionService->createSuggestion($data, auth()->id(), $photo);

        return response()->json([
            'message' => 'Suggestion successfully submitted.',
            'data' => $suggestion,
        ], 201);
    }

    public function pendingByUser(): JsonResponse
    {
        $userId = auth()->id();

        $suggestions = $this->fuelPriceSuggestionService->getPendingSuggestionsForUser($userId);

        return response()->json([
            'data' => $suggestions,
        ]);
    }

    public function update(UpdateFuelPriceSuggestionRequest $request, FuelPriceSuggestion $suggestion)
    {
        $data = $request->validated();

        if ($suggestion->status_id !== 1) {
            return response()->json([
                'error' => 'Only pending suggestions can be updated.',
            ], 422);
        }

        $this->fuelPriceSuggestionService->updateSuggestion($suggestion, $data);

        return response()->json([
            'message' => 'Suggestion updated successfully.',
        ]);
    }

    public function pendingAll(): JsonResponse
    {
        $pendingSuggestions = $this->fuelPriceSuggestionService->getAllPendingSuggestions();

        return response()->json([
            'data' => $pendingSuggestions,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $suggestion = $this->fuelPriceSuggestionService->getPendingSuggestionById($id);

        if (! $suggestion) {
            return response()->json([
                'error' => 'Pending suggestion not found.',
            ], 404);
        }

        return response()->json([
            'data' => $suggestion,
        ]);
    }

    public function approve(int $id): JsonResponse
    {
        $suggestion = $this->fuelPriceSuggestionService->approveSuggestion($id);

        if (! $suggestion) {
            return response()->json([
                'error' => 'Pending suggestion not found.',
            ], 404);
        }

        return response()->json([
            'message' => 'Suggestion approved successfully.',
            'data' => $suggestion,
        ]);
    }

    public function reject(int $id): JsonResponse
    {
        $suggestion = $this->fuelPriceSuggestionService->rejectSuggestion($id);

        if (! $suggestion) {
            return response()->json([
                'error' => 'Pending suggestion not found.',
            ], 404);
        }

        return response()->json([
            'message' => 'Suggestion rejected successfully.',
            'data' => $suggestion,
        ]);
    }
}
