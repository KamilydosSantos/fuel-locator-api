<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('data/cities.csv');
        $file = fopen($path, 'r');

        $header = fgetcsv($file, 0, ',');

        while (($row = fgetcsv($file, 0, ',')) !== false) {
            $data = array_combine($header, $row);

            City::create([
                'name' => $data['name'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'state' => $data['state'],
            ]);
        }

        fclose($file);
    }
}
