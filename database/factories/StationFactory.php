<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\Station;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Station>
 */
class StationFactory extends Factory
{
    protected $model = Station::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'address_id' => Address::inRandomOrder()->value('id') ?? Address::factory(),
            'name' => $this->faker->company().' '.$this->faker->companySuffix(),
            'brand' => $this->faker->randomElement([
                'Shell',
                'Petrobras',
                'Ipiranga',
                null,
            ]),
        ];
    }
}
