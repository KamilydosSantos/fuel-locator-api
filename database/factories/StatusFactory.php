<?php

namespace Database\Factories;

use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Status>
 */
class StatusFactory extends Factory
{
    protected $model = Status::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'pending',
        ];
    }

    public function pending()
    {
        return $this->state(fn () => ['name' => 'pending']);
    }

    public function approved()
    {
        return $this->state(fn () => ['name' => 'approved']);
    }

    public function rejected()
    {
        return $this->state(fn () => ['name' => 'rejected']);
    }
}
