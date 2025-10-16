<?php

namespace Tests\Feature;

use App\Models\Fuel;
use App\Models\FuelPrice;
use App\Models\Station;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SuggestFuelPriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_collaborator_can_suggest_fuel_price(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $photo = UploadedFile::fake()->image('fuel.jpg');

        Sanctum::actingAs($collaborator);

        $formData = [
            'fuel_id' => $fuel->id,
            'station_id' => $station->id,
            'suggested_price' => 5.49,
            'photo' => $photo,
        ];

        $response = $this->postJson('api/fuel-price-suggestions', $formData);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Suggestion successfully submitted.',
            ]);

        $fuelPriceSaved = FuelPrice::where('fuel_id', $fuel->id)
            ->where('station_id', $station->id)
            ->first();

        $this->assertDatabaseHas('fuel_price_suggestions', [
            'user_id' => $collaborator->id,
            'fuel_price_id' => $fuelPriceSaved->id,
            'status_id' => 1,
            'suggested_price' => 5.49,
        ]);
    }

    public function test_non_collaborator_cannot_suggest_fuel_price(): void
    {
        $user = User::factory()->create(['role_id' => 2]);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $photo = UploadedFile::fake()->image('fuel.jpg');

        Sanctum::actingAs($user);

        $formData = [
            'fuel_id' => $fuel->id,
            'station_id' => $station->id,
            'suggested_price' => 5.49,
            'photo' => $photo,
        ];

        $response = $this->postJson('api/fuel-price-suggestions', $formData);

        $response->assertStatus(403)
            ->assertJson([
                'error' => 'Unauthorized.',
            ]);
    }

    public function test_guest_cannot_suggest_fuel_price(): void
    {
        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $photo = UploadedFile::fake()->image('fuel.jpg');

        $formData = [
            'fuel_id' => $fuel->id,
            'station_id' => $station->id,
            'suggested_price' => 5.49,
            'photo' => $photo,
        ];

        $response = $this->postJson('api/fuel-price-suggestions', $formData);

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }

    public function test_collaborator_cannot_suggest_fuel_price_without_fuel_id(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);

        $station = Station::factory()->create(['id' => 1]);

        $photo = UploadedFile::fake()->image('fuel.jpg');

        Sanctum::actingAs($collaborator);

        $formData = [
            'station_id' => $station->id,
            'suggested_price' => 5.49,
            'photo' => $photo,
        ];

        $response = $this->postJson('api/fuel-price-suggestions', $formData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['fuel_id']);
    }

    public function test_collaborator_cannot_suggest_fuel_price_without_station_id(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);

        $fuel = Fuel::factory()->create(['id' => 1]);

        $photo = UploadedFile::fake()->image('fuel.jpg');

        Sanctum::actingAs($collaborator);

        $formData = [
            'fuel_id' => $fuel->id,
            'suggested_price' => 5.49,
            'photo' => $photo,
        ];

        $response = $this->postJson('api/fuel-price-suggestions', $formData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['station_id']);
    }

    public function test_collaborator_cannot_suggest_price_with_non_numeric_or_non_existent_price(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $photo = UploadedFile::fake()->image('fuel.jpg');

        Sanctum::actingAs($collaborator);

        $formData = [
            'fuel_id' => $fuel->id,
            'station_id' => $station->id,
            'photo' => $photo,
        ];

        $response = $this->postJson('api/fuel-price-suggestions', $formData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['suggested_price']);

        $formData = [
            'fuel_id' => $fuel->id,
            'station_id' => $station->id,
            'suggested_price' => 'abc',
            'photo' => $photo,
        ];

        $response = $this->postJson('api/fuel-price-suggestions', $formData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['suggested_price']);
    }
}
