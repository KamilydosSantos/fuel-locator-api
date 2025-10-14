<?php

namespace App\Console\Commands;

use App\Models\Address;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class GeocodeAddresses extends Command
{
    protected $signature = 'geocode:addresses {--state=}';

    protected $description = 'Geocodifica os endereços de um estado usando Nominatim';

    public function handle()
    {
        $state = strtoupper($this->option('state'));
        $this->info("Geocodificando endereços de: {$state}");

        $addresses = Address::whereNull('latitude')
            ->whereHas('city', fn ($q) => $q->where('state', $state))
            ->get();

        $cache = [];

        foreach ($addresses as $address) {
            $street = "{$address->street}, {$address->number}";
            $city = $address->city->name;
            $neighborhood = $address->neighborhood;
            $stateDb = $address->city->state;
            $country = 'Brasil';

            $this->info("🔍 Buscando: {$street}, {$neighborhood}, {$city} - {$stateDb}, {$country}");

            $url = 'https://nominatim.openstreetmap.org/search';
            $response = Http::withHeaders([
                'User-Agent' => 'FuelLocatorApp/1.0 (kamilysantos.cm052@academico.ifsul.edu.br)',
            ])->timeout(10)->get($url, [
                'street' => $street,
                'city' => $city,
                'state' => $stateDb,
                'country' => $country,
                'format' => 'json',
                'limit' => 1,
            ]);

            $data = $response->json();

            if (! empty($data)) {
                $lat = $data[0]['lat'];
                $lon = $data[0]['lon'];

                $address->update([
                    'latitude' => $lat,
                    'longitude' => $lon,
                ]);

                $cache[] = [
                    'address_id' => $address->id,
                    'street' => $street,
                    'neighborhood' => $neighborhood,
                    'city' => $city,
                    'state' => $stateDb,
                    'latitude' => $lat,
                    'longitude' => $lon,
                ];

                $this->info("✓ {$street}, {$city} => {$lat}, {$lon}");
            } else {
                $this->warn("✗ Não encontrado: {$street}, {$neighborhood}, {$city} - {$stateDb}");
            }

            sleep(1); // respeita limite de 1 requisição por segundo
        }

        Storage::put("geocoding_cache/{$state}.json", json_encode($cache, JSON_PRETTY_PRINT));
        $this->info("Geocodificação finalizada e salva em storage/app/geocoding_cache/{$state}.json");
    }
}
