<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesTableSeeder::class,
            StatusSeeder::class,
            UserSeeder::class,
            RoleChangeRequestSeeder::class,
            CitySeeder::class,
            // AddressSeeder::class,
            // StationSeeder::class,
            FuelSeeder::class,
            // FuelPriceSeeder::class,
            FuelPriceSuggestionSeeder::class,
        ]);
    }
}
