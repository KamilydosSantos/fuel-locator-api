<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\City;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    protected $model = Address::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $city = City::inRandomOrder()->first();

        return [
            'city_id' => $city ? $city->id : City::factory(),
            'street' => $this->faker->streetName(),
            'number' => $this->faker->buildingNumber(),
            'neighborhood' => $this->faker->streetSuffix(),
            'zip_code' => $this->faker->numerify('########'),
            'latitude' => $city ? $city->latitude + $this->faker->randomFloat(7, -0.01, 0.01) : null,
            'longitude' => $city ? $city->longitude + $this->faker->randomFloat(7, -0.01, 0.01) : null,
        ];
    }
}
