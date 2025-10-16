<?php

namespace App\Observers;

use App\Models\Fuel;
use App\Models\FuelPrice;
use App\Models\Station;

class StationObserver
{
    /**
     * Handle the Station "created" event.
     */
    public function created(Station $station): void
    {
        $fuels = Fuel::all();
        if ($fuels->isEmpty()) {
            return;
        }

        $data = $fuels->map(fn ($f) => [
            'station_id' => $station->id,
            'fuel_id' => $f->id,
            'price' => 0,
            'is_valid' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();

        FuelPrice::insert($data);
    }

    /**
     * Handle the Station "updated" event.
     */
    public function updated(Station $station): void
    {
        //
    }

    /**
     * Handle the Station "deleted" event.
     */
    public function deleted(Station $station): void
    {
        //
    }

    /**
     * Handle the Station "restored" event.
     */
    public function restored(Station $station): void
    {
        //
    }

    /**
     * Handle the Station "force deleted" event.
     */
    public function forceDeleted(Station $station): void
    {
        //
    }
}
