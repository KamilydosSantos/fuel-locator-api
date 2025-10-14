<?php

namespace App\Console\Commands;

use App\Models\Address;
use App\Models\City;
use App\Models\Station;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ImportStations extends Command
{
    protected $signature = 'import:stations {--state=}';

    protected $description = 'Importa postos da API da ANP e salva no banco e JSON local';

    public function handle()
    {
        $state = strtoupper($this->option('state'));
        $this->info("Importando postos do estado: {$state}");

        $page = 1;
        $allStations = [];

        do {
            $url = "https://revendedoresapi.anp.gov.br/v1/combustivel?uf={$state}&numeropagina={$page}";
            $response = Http::get($url);
            $responseJson = $response->json();
            $data = $responseJson['data'] ?? [];

            if (empty($data)) {
                break;
            }

            foreach ($data as $item) {
                $allStations[] = $item;

                // --- endereço base ---
                $cityName = $this->normalizeString($item['municipio']);

                $city = City::whereRaw('UPPER(name) = ?', [$cityName])
                    ->where('state', $state)
                    ->first();

                if (! $city) {
                    continue;
                } // ignora se cidade não existir

                [$street, $number] = $this->parseAddress($item['endereco']);

                $address = Address::create([
                    'city_id' => $city->id,
                    'street' => $street,
                    'number' => $number,
                    'neighborhood' => $item['bairro'],
                    'zip_code' => $item['cep'],
                    'latitude' => null,
                    'longitude' => null,
                ]);

                Station::create([
                    'address_id' => $address->id,
                    'name' => $item['razaoSocial'],
                    'brand' => $item['distribuidora'] ?? 'Desconhecida',
                ]);
            }

            $page++;
            sleep(1); // respeita limite da API
        } while (! empty($data));

        // --- salva JSON bruto local ---
        Storage::put("anp_data/{$state}.json", json_encode($allStations, JSON_PRETTY_PRINT));

        $this->info("Importação finalizada e salva em storage/app/anp_data/{$state}.json");
    }

    private function normalizeString($string)
    {
        // remove acentos e coloca em maiúsculas
        $string = iconv('UTF-8', 'ASCII//TRANSLIT', $string);

        return mb_strtoupper($string);
    }

    private function parseAddress($rawAddress)
    {
        // Divide em duas partes, usando a vírgula como separador
        $parts = explode(',', $rawAddress, 2);

        // Rua é sempre a primeira parte
        $street = trim($parts[0] ?? '');

        // Número é o que vier depois da vírgula
        $number = isset($parts[1]) ? trim($parts[1]) : 'S/N';

        // Se vier vazio ou algo inválido, define como "S/N"
        if ($number === '' || strcasecmp($number, 'S/N') === 0) {
            $number = 'S/N';
        }

        return [$street, $number];
    }
}
