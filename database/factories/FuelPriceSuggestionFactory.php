<?php

namespace Database\Factories;

use App\Models\FuelPrice;
use App\Models\FuelPriceSuggestion;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FuelPriceSuggestion>
 */
class FuelPriceSuggestionFactory extends Factory
{
    protected $model = FuelPriceSuggestion::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()?->id ?? User::factory(),
            'fuel_price_id' => FuelPrice::inRandomOrder()->first()?->id ?? FuelPrice::factory(),
            'status_id' => Status::inRandomOrder()->first()?->id ?? Status::factory(),
            'suggested_price' => $this->faker->randomFloat(2, 4.50, 8.00),
            'photo_path' => 'photos/'.$this->faker->uuid().'.jpg',
            'suggested_at' => $this->faker->dateTimeBetween('-10 days', 'now'),
        ];
    }
}
