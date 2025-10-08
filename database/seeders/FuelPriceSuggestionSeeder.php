<?php

namespace Database\Seeders;

use App\Models\FuelPriceSuggestion;
use Illuminate\Database\Seeder;

class FuelPriceSuggestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FuelPriceSuggestion::factory(200)->create();
    }
}
