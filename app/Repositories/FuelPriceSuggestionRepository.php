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

    public function getByUser(int $userId): Collection
    {
        return $this->model
            ->with(['fuel', 'station'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getApprovedCountByUser(int $userId): int
    {
        return $this->model
            ->where('user_id', $userId)
            ->where('status_id', 2)
            ->count();
    }

    public function getOlderPendingSuggestions(int $fuelPriceId, int $approvedSuggestionId, \Carbon\Carbon $approvedAt): Collection
    {
        return $this->model
            ->with(['user', 'fuelPrice.fuel', 'fuelPrice.station'])
            ->where('fuel_price_id', $fuelPriceId)
            ->where('status_id', 1)
            ->where('id', '!=', $approvedSuggestionId)
            ->where('created_at', '<', $approvedAt)
            ->get();
    }

    public function updatePendingSuggestion(FuelPriceSuggestion $suggestion, array $data): FuelPriceSuggestion
    {
        $suggestion->update($data);

        return $suggestion;
    }

    public function rejectOlderPendingSuggestions(int $fuelPriceId, int $approvedSuggestionId, \Carbon\Carbon $approvedAt): void
    {
        $this->model
            ->where('fuel_price_id', $fuelPriceId)
            ->where('status_id', 1)
            ->where('id', '!=', $approvedSuggestionId)
            ->where('created_at', '<', $approvedAt)
            ->update([
                'status_id' => 3,
            ]);
    }

    public function getAllPending(): Collection
    {
        return $this->model
            ->with(['user', 'fuel', 'station'])
            ->where('status_id', 1)
            ->orderByDesc('created_at')
            ->get();
    }

    public function findPendingById(int $suggestionId): ?FuelPriceSuggestion
    {
        return $this->model
            ->with(['user', 'fuelPrice', 'fuel', 'station', 'station.address', 'station.address.city'])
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

    public function delete(FuelPriceSuggestion $suggestion): bool
    {
        return $suggestion->delete();
    }
}
