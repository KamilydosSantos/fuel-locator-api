<?php

namespace Database\Seeders;

use App\Models\Station;
use Illuminate\Database\Seeder;

class StationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('data/stations.csv');
        $file = fopen($path, 'r');

        $header = fgetcsv($file, 0, ',');

        while (($row = fgetcsv($file, 0, ',')) !== false) {
            $data = array_combine($header, $row);

            Station::create([
                'id' => $data['id'],
                'address_id' => $data['address_id'],
                'name' => $data['name'],
                'brand' => $data['brand'],
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]);
        }

        fclose($file);
    }
}
