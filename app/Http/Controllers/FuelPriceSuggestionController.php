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

        $photoFile = $request->file('photo');
        $photoUrl = $request->input('photo_url');

        $suggestion = $this->fuelPriceSuggestionService->createSuggestion(
            $data,
            auth()->id(),
            $photoFile,
            $photoUrl
        );

        return response()->json([
            'message' => 'Suggestion successfully submitted.',
            'data' => $suggestion,
        ], 201);
    }

    public function getByUser(): JsonResponse
    {
        $userId = auth()->id();

        $suggestions = $this->fuelPriceSuggestionService->getSuggestionsForUser($userId);

        return response()->json([
            'data' => $suggestions,
        ]);
    }

    public function approvedCountByUser(int $userId)
    {
        $count = $this->fuelPriceSuggestionService->getApprovedCountForUser($userId);

        return response()->json([
            'user_id' => $userId,
            'approved_count' => $count,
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

        $photoFile = $request->file('photo');
        $photoUrl = $request->input('photo_url');

        $this->fuelPriceSuggestionService->updateSuggestion(
            $suggestion,
            $data,
            $photoFile,
            $photoUrl
        );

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

    public function show(int $suggestion)
    {
        try {
            $data = $this->fuelPriceSuggestionService->getPendingSuggestionById($suggestion);

            return response()->json([
                'data' => $data,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 404);
        }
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

    public function destroy(int $suggestion)
    {
        try {
            $this->fuelPriceSuggestionService->deleteSuggestion($suggestion);

            return response()->json([
                'message' => 'Suggestion deleted successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
