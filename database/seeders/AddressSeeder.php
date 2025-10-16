<?php

namespace Database\Seeders;

use App\Models\Address;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('data/addresses.csv');
        $file = fopen($path, 'r');

        $header = fgetcsv($file, 0, ',');

        while (($row = fgetcsv($file, 0, ',')) !== false) {
            $data = array_combine($header, $row);

            Address::create([
                'id' => $data['id'],
                'city_id' => $data['city_id'],
                'street' => $data['street'],
                'number' => $data['number'],
                'neighborhood' => $data['neighborhood'],
                'zip_code' => $data['zip_code'],
                'latitude' => $data['latitude'] === '\N' ? null : $data['latitude'],
                'longitude' => $data['longitude'] === '\N' ? null : $data['longitude'],
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]);
        }

        fclose($file);
    }
}
