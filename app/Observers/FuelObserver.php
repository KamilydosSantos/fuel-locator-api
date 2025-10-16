<?php

namespace App\Observers;

use App\Models\Fuel;
use App\Models\FuelPrice;
use App\Models\Station;

class FuelObserver
{
    /**
     * Handle the Fuel "created" event.
     */
    public function created(Fuel $fuel): void
    {
        $stations = Station::all();
        if ($stations->isEmpty()) {
            return;
        }

        $data = $stations->map(fn ($s) => [
            'station_id' => $s->id,
            'fuel_id' => $fuel->id,
            'price' => 0,
            'is_valid' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();

        FuelPrice::insert($data);
    }

    /**
     * Handle the Fuel "updated" event.
     */
    public function updated(Fuel $fuel): void
    {
        //
    }

    /**
     * Handle the Fuel "deleted" event.
     */
    public function deleted(Fuel $fuel): void
    {
        //
    }

    /**
     * Handle the Fuel "restored" event.
     */
    public function restored(Fuel $fuel): void
    {
        //
    }

    /**
     * Handle the Fuel "force deleted" event.
     */
    public function forceDeleted(Fuel $fuel): void
    {
        //
    }
}
