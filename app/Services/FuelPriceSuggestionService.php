<?php

namespace App\Services;

use App\Models\FuelPriceSuggestion;
use App\Repositories\FuelPriceRepository;
use App\Repositories\FuelPriceSuggestionRepository;
use Illuminate\Support\Collection;

class FuelPriceSuggestionService
{
    protected $FuelPriceSuggestionRepository;

    protected $FuelPriceRepository;

    public function __construct(FuelPriceSuggestionRepository $fuelPriceSuggestionRepository, FuelPriceRepository $fuelPriceRepository)
    {
        $this->fuelPriceSuggestionRepository = $fuelPriceSuggestionRepository;
        $this->fuelPriceRepository = $fuelPriceRepository;
    }

    public function createSuggestion(array $data, int $userId, $photo = null): FuelPriceSuggestion
    {
        $fuelPrice = $this->fuelPriceRepository->findByStationAndFuel(
            $data['station_id'],
            $data['fuel_id'],
        );

        if (! $fuelPrice) {
            throw ValidationException::withMessages([
                'fuel_id' => 'No price record found for the selected station and fuel.',
            ]);
        }

        if ($photo) {
            $path = $photo->store('suggestions', 'public');
            $data['photo_path'] = $path;
        }

        return $this->fuelPriceSuggestionRepository->create([
            'fuel_price_id' => $fuelPrice->id,
            'user_id' => $userId,
            'suggested_price' => $data['suggested_price'],
            'photo_path' => $data['photo_path'] ?? null,
        ]);
    }

    public function getPendingSuggestionsForUser(int $userId): Collection
    {
        return $this->fuelPriceSuggestionRepository->getPendingByUser($userId);
    }

    public function updateSuggestion(FuelPriceSuggestion $suggestion, array $data): FuelPriceSuggestion
    {
        if (isset($data['photo'])) {
            $data['photo_path'] = $data['photo']->store('suggestions', 'public');
            unset($data['photo']);
        }

        return $this->fuelPriceSuggestionRepository->updatePendingSuggestion($suggestion, $data);
    }

    public function getAllPendingSuggestions(): Collection
    {
        return $this->fuelPriceSuggestionRepository->getAllPending();
    }

    public function getPendingSuggestionById(int $id): ?FuelPriceSuggestion
    {
        return $this->fuelPriceSuggestionRepository->findPendingById($id);
    }

    public function approveSuggestion(int $id): ?FuelPriceSuggestion
    {
        $suggestion = $this->fuelPriceSuggestionRepository->findPendingById($id);

        if (! $suggestion) {
            return null;
        }

        $fuelPrice = $suggestion->fuelPrice;
        $this->fuelPriceRepository->update($fuelPrice, [
            'price' => $suggestion->suggested_price,
            'is_valid' => true,
        ]);

        $this->fuelPriceSuggestionRepository->updateStatus($suggestion, 2);

        return $suggestion->fresh(['user', 'fuelPrice']);
    }

    public function rejectSuggestion(int $id): ?FuelPriceSuggestion
    {
        $suggestion = $this->fuelPriceSuggestionRepository->findPendingById($id);

        if (! $suggestion) {
            return null;
        }

        $this->fuelPriceSuggestionRepository->updateStatus($suggestion, 3);

        return $suggestion->fresh(['user', 'fuelPrice']);
    }
}
