<?php

namespace App\Console\Commands;

use App\Jobs\ImportStationsJob;
use App\Models\City;
use Illuminate\Console\Command;

class ImportStationsCommand extends Command
{
    protected $signature = 'osm:import-stations {--city=}';

    protected $description = 'Import or update fuel stations using OpenStreetMap and reverse geocoding.';

    public function handle(): void
    {
        $cityOption = $this->option('city');

        if ($cityOption) {
            $city = City::where('name', $cityOption)->first();

            if (! $city) {
                $this->error("City '{$cityOption}' not found.");

                return;
            }

            ImportStationsJob::dispatch($city);
            $this->info("Job dispatched for: {$city->name}");

            return;
        }

        $cities = City::where('state', 'RS')->get();
        foreach ($cities as $city) {
            ImportStationsJob::dispatch($city);
            $this->info("Job dispatched for: {$city->name}");
        }

        $this->info('All import jobs have been successfully queued.');
    }
}
    