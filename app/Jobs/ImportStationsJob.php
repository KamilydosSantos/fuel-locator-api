<?php

namespace App\Jobs;

use App\Models\City;
use App\Services\OpenStreetMapService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportStationsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public City $city;

    public function __construct(City $city)
    {
        $this->city = $city;
    }

    public function handle(OpenStreetMapService $osmService): void
    {
        $osmService->importStationsByCity($this->city);
    }
}
