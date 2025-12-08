<?php

namespace App\Services;

use App\Jobs\SendFuelPriceSuggestionStatusEmail;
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

    public function createSuggestion(array $data, int $userId, $photoFile = null, $photoUrl = null): FuelPriceSuggestion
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

        if ($photoFile) {
            $path = $photoFile->store('suggestions', 'public');
            $data['photo_path'] = $path;
        } elseif ($photoUrl) {
            $data['photo_path'] = $photoUrl;
        }

        return $this->fuelPriceSuggestionRepository->create([
            'fuel_price_id' => $fuelPrice->id,
            'user_id' => $userId,
            'suggested_price' => $data['suggested_price'],
            'photo_path' => $data['photo_path'] ?? null,
        ]);
    }

    public function getSuggestionsForUser(int $userId): Collection
    {
        return $this->fuelPriceSuggestionRepository->getByUser($userId);
    }

    public function getApprovedCountForUser(int $userId): int
    {
        return $this->fuelPriceSuggestionRepository->getApprovedCountByUser($userId);
    }

    public function updateSuggestion(FuelPriceSuggestion $suggestion, array $data, $photoFile = null, $photoUrl = null): FuelPriceSuggestion
    {
        if (isset($data['fuel_id'])) {
            $fuelPrice = $this->fuelPriceRepository->findByStationAndFuel(
                $suggestion->fuelPrice->station_id,
                $data['fuel_id']
            );

            if (! $fuelPrice) {
                throw ValidationException::withMessages([
                    'fuel_id' => 'Não existe registro de preço para este combustível neste posto.',
                ]);
            }

            $data['fuel_price_id'] = $fuelPrice->id;
            unset($data['fuel_id']);
        }

        if ($photoFile) {
            $data['photo_path'] = $photoFile->store('suggestions', 'public');
        } elseif ($photoUrl) {
            $data['photo_path'] = $photoUrl;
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

        $olderSuggestions = $this->fuelPriceSuggestionRepository->getOlderPendingSuggestions(
            $suggestion->fuel_price_id,
            $suggestion->id,
            $suggestion->created_at
        );

        $this->fuelPriceSuggestionRepository->rejectOlderPendingSuggestions(
            $suggestion->fuel_price_id,
            $suggestion->id,
            $suggestion->created_at
        );

        foreach ($olderSuggestions as $oldSuggestion) {
            SendFuelPriceSuggestionStatusEmail::dispatch(
                $oldSuggestion,
                'rejected'
            );
        }

        $suggestion = $suggestion->fresh(['user', 'fuelPrice.fuel', 'fuelPrice.station']);

        SendFuelPriceSuggestionStatusEmail::dispatch($suggestion, 'approved');

        return $suggestion;
    }

    public function rejectSuggestion(int $id): ?FuelPriceSuggestion
    {
        $suggestion = $this->fuelPriceSuggestionRepository->findPendingById($id);

        if (! $suggestion) {
            return null;
        }

        $this->fuelPriceSuggestionRepository->updateStatus($suggestion, 3);

        $suggestion = $suggestion->fresh(['user', 'fuelPrice']);

        SendFuelPriceSuggestionStatusEmail::dispatch($suggestion, 'rejected');

        return $suggestion;
    }

    public function deleteSuggestion(int $id): void
    {
        $suggestion = $this->fuelPriceSuggestionRepository->findPendingById($id);

        if (! $suggestion) {
            abort(404, 'Suggestion not found');
        }
        if ($suggestion->user_id !== auth()->id()) {
            abort(403, 'Not authorized to delete this suggestion');
        }

        $this->fuelPriceSuggestionRepository->delete($suggestion);
    }
}
