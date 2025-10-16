<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFuelPriceSuggestionRequest;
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

    public function pending(): JsonResponse
    {
        $userId = auth()->id();

        $suggestions = $this->fuelPriceSuggestionService->getPendingSuggestionsForUser($userId);

        return response()->json([
            'data' => $suggestions,
        ]);
    }
}
