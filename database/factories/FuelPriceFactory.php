<?php

namespace Database\Factories;

use App\Models\Fuel;
use App\Models\FuelPrice;
use App\Models\Station;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FuelPrice>
 */
class FuelPriceFactory extends Factory
{
    protected $model = FuelPrice::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'station_id' => Station::inRandomOrder()->value('id') ?? Station::factory(),
            'fuel_id' => Fuel::inRandomOrder()->value('id') ?? Fuel::factory(),
            'price' => $this->faker->randomFloat(2, 4.50, 7.50),
            'is_valid' => true,
            'last_updated_at' => $this->faker->dateTimeBetween('-2 days', 'now'),
        ];
    }
}
