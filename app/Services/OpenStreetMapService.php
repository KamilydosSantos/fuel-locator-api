<?php

namespace App\Services;

use App\Models\Address;
use App\Models\City;
use App\Models\Station;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenStreetMapService
{
    public function importStationsByCity(City $city): void
    {
        try {
            $query = <<<QL
                [out:json][timeout:25];
                area["name"="{$city->name}"]->.a;
                (node["amenity"="fuel"](area.a););
                out;
                QL;

            $response = Http::get('https://overpass-api.de/api/interpreter', [
                'data' => $query,
            ]);

            if (! $response->ok()) {
                Log::warning("Failed to retrieve data from OpenStreetMap for {$city->name}");

                return;
            }

            $data = $response->json();

            if (empty($data['elements'])) {
                Log::info("No gas stations found for {$city->name}");

                return;
            }

            Log::info('Found '.count($data['elements'])." gas stations on OpenStreetMap for {$city->name}");

            foreach ($data['elements'] as $node) {
                $tags = $node['tags'] ?? [];

                $street = $tags['addr:street'] ?? 'Unknown';
                $number = $tags['addr:housenumber'] ?? 'N/A';
                $neighborhood = $tags['addr:suburb'] ?? 'Not informed';

                $zipCode = $tags['addr:postcode'] ?? '00000000';
                $zipCode = preg_replace('/[^0-9]/', '', $zipCode);

                $address = Address::updateOrCreate(
                    [
                        'city_id' => $city->id,
                        'latitude' => $node['lat'],
                        'longitude' => $node['lon'],
                    ],
                    [
                        'street' => $street,
                        'number' => $number,
                        'neighborhood' => $neighborhood,
                        'zip_code' => $zipCode,
                    ]
                );

                Station::updateOrCreate(
                    [
                        'osm_id' => $node['id'],
                    ],
                    [
                        'address_id' => $address->id,
                        'name' => $tags['name'] ?? 'Unnamed Station',
                        'brand' => $tags['brand'] ?? null,
                    ]
                );
            }

            Log::info("OpenStreetMap import completed successfully for {$city->name}");

        } catch (\Exception $e) {
            Log::error("Error importing locations for {$city->name}: ".$e->getMessage());
        }
    }

    public function completeMissingAddresses(): void
    {
        $incomplete = Address::where(function ($q) {
            $q->whereNull('street')
                ->orWhere('street', 'Unknown')
                ->orWhere('number', 'N/A')
                ->orWhereNull('zip_code')
                ->orWhere('zip_code', '00000000');
        })
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        Log::info("Checking {$incomplete->count()} incomplete addresses...");

        foreach ($incomplete as $address) {
            try {
                usleep(1100000);

                $url = 'https://nominatim.openstreetmap.org/reverse';

                $response = Http::withHeaders([
                    'User-Agent' => 'FuelLocatorApp/1.0 (+https://github.com/kamilysantos; kamilysantos.cm052@academico.ifsul.edu.br)',
                    'Accept-Language' => 'pt-BR',
                ])
                    ->timeout(15)
                    ->get($url, [
                        'lat' => $address->latitude,
                        'lon' => $address->longitude,
                        'format' => 'json',
                        'addressdetails' => 1,
                        'email' => 'kamilysantos.cm052@academico.ifsul.edu.br',
                    ]);

                if (! $response->ok()) {
                    Log::warning("Nominatim failed ({$response->status()}) for ID {$address->id}");

                    continue;
                }

                $data = $response->json();
                $addr = $data['address'] ?? [];

                if (empty($addr)) {
                    Log::warning("Nominatim returned empty for ID {$address->id}");

                    continue;
                }

                $street = $addr['road'] ?? $address->street;
                $number = $addr['house_number'] ?? $address->number;
                $neighborhood = $addr['suburb'] ?? ($addr['neighbourhood'] ?? $address->neighborhood);
                $zip = $addr['postcode'] ?? $address->zip_code;

                if ($zip) {
                    $zip = preg_replace('/[^0-9]/', '', $zip);
                }

                $address->update([
                    'street' => $street ?? $address->street,
                    'number' => $number ?? $address->number,
                    'neighborhood' => $neighborhood ?? $address->neighborhood,
                    'zip_code' => $zip ?? $address->zip_code,
                ]);

                Log::info("Address {$address->id} updated.");

            } catch (\Throwable $e) {
                Log::error("Error completing address {$address->id}: ".$e->getMessage());
            }
        }

        Log::info('Address update process completed!');
    }
}
