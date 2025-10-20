<?php

namespace App\Repositories;

use App\Contracts\FuelPriceSuggestionRepositoryContract;
use App\Models\FuelPriceSuggestion;
use Illuminate\Support\Collection;

class FuelPriceSuggestionRepository implements FuelPriceSuggestionRepositoryContract
{
    protected $model;

    public function __construct(FuelPriceSuggestion $model)
    {
        $this->model = $model;
    }

    public function create(array $data): FuelPriceSuggestion
    {
        return $this->model->create($data);
    }

    public function getPendingByUser(int $userId): Collection
    {
        return $this->model
            ->where('user_id', $userId)
            ->where('status_id', 1)
            ->with(['fuelPrice.fuel', 'fuelPrice.station'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function updatePendingSuggestion(FuelPriceSuggestion $suggestion, array $data): FuelPriceSuggestion
    {
        $suggestion->update($data);

        return $suggestion;
    }

    public function getAllPending(): Collection
    {
        return $this->model
            ->with(['user', 'fuelPrice.fuel', 'fuelPrice.station'])
            ->where('status_id', 1)
            ->orderByDesc('created_at')
            ->get();
    }

    public function findPendingById(int $suggestionId): ?FuelPriceSuggestion
    {
        return $this->model
            ->with(['user', 'fuelPrice.fuel', 'fuelPrice.station'])
            ->where('status_id', 1)
            ->where('id', $suggestionId)
            ->first();
    }

    public function updateStatus(FuelPriceSuggestion $suggestion, int $statusId): FuelPriceSuggestion
    {
        $suggestion->update([
            'status_id' => $statusId,
        ]);

        return $suggestion;
    }
}
