<?php

namespace Database\Factories;

use App\Models\RoleChangeRequest;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RoleChangeRequest>
 */
class RoleChangeRequestFactory extends Factory
{
    protected $model = RoleChangeRequest::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status_id' => Status::factory(),
            'cpf' => $this->faker->numerify('###.###.###-##'),
            'phone' => $this->faker->numerify('(##) #####-####'),
        ];
    }

    public function pending()
    {
        return $this->state(function (array $attributes) {
            return [
                'status_id' => Status::where('name', 'pending')->first()->id ?? 1,
            ];
        });
    }

    public function approved()
    {
        return $this->state(function (array $attributes) {
            return [
                'status_id' => Status::where('name', 'approved')->first()->id ?? 2,
            ];
        });
    }
}
