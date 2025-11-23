<?php

namespace App\Contracts;

use App\Models\FuelPriceSuggestion;
use Illuminate\Support\Collection;

interface FuelPriceSuggestionRepositoryContract
{
    public function create(array $data): FuelPriceSuggestion;

    public function getByUser(int $userId): Collection;

    public function getApprovedCountByUser(int $userId): int;

    public function updatePendingSuggestion(FuelPriceSuggestion $suggestion, array $data): FuelPriceSuggestion;

    public function getAllPending(): Collection;

    public function findPendingById(int $suggestionId): ?FuelPriceSuggestion;

    public function updateStatus(FuelPriceSuggestion $suggestion, int $statusId): FuelPriceSuggestion;

    public function delete(FuelPriceSuggestion $suggestion): bool;
}
