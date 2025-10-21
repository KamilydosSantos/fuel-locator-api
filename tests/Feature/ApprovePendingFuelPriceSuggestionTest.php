<?php

namespace Tests\Feature;

use App\Models\Fuel;
use App\Models\FuelPrice;
use App\Models\FuelPriceSuggestion;
use App\Models\Station;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApprovePendingFuelPriceSuggestionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_pending_fuel_price_suggestion(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $fuelPrice = FuelPrice::where('fuel_id', $fuel->id)
            ->where('station_id', $station->id)
            ->first();

        $suggestion = FuelPriceSuggestion::factory()->create([
            'user_id' => $collaborator->id,
            'fuel_price_id' => $fuelPrice->id,
            'status_id' => 1,
            'suggested_price' => 5.49,
        ]);

        $admin = User::factory()->create(['role_id' => 1]);
        Sanctum::actingAs($admin);

        $response = $this->patchJson("api/fuel-price-suggestions/{$suggestion->id}/approve");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $suggestion->id,
                    'status_id' => 2,
                ],
            ]);

        $this->assertDatabaseHas('fuel_price_suggestions', [
            'id' => $suggestion->id,
            'status_id' => 2,
        ]);

        $this->assertDatabaseHas('fuel_prices', [
            'fuel_id' => $fuel->id,
            'station_id' => $station->id,
            'is_valid' => true,
            'price' => 5.49,
        ]);
    }

    public function test_non_admin_cannot_approve_pending_fuel_price_suggestion(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $fuelPrice = FuelPrice::where('fuel_id', $fuel->id)
            ->where('station_id', $station->id)
            ->first();

        $suggestion = FuelPriceSuggestion::factory()->create([
            'user_id' => $collaborator->id,
            'fuel_price_id' => $fuelPrice->id,
            'status_id' => 1,
            'suggested_price' => 5.49,
        ]);

        Sanctum::actingAs($collaborator);

        $response = $this->patchJson("api/fuel-price-suggestions/{$suggestion->id}/approve");

        $response->assertStatus(403)
            ->assertJson([
                'error' => 'Unauthorized.',
            ]);
    }

    public function test_guest_cannot_approve_pending_fuel_price_suggestion(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $fuelPrice = FuelPrice::where('fuel_id', $fuel->id)
            ->where('station_id', $station->id)
            ->first();

        $suggestion = FuelPriceSuggestion::factory()->create([
            'user_id' => $collaborator->id,
            'fuel_price_id' => $fuelPrice->id,
            'status_id' => 1,
            'suggested_price' => 5.49,
        ]);

        $response = $this->patchJson("api/fuel-price-suggestions/{$suggestion->id}/approve");

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }

    public function test_admin_cannot_approve_not_pending_fuel_price_suggestion(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $fuelPrice = FuelPrice::where('fuel_id', $fuel->id)
            ->where('station_id', $station->id)
            ->first();

        $suggestion = FuelPriceSuggestion::factory()->create([
            'user_id' => $collaborator->id,
            'fuel_price_id' => $fuelPrice->id,
            'status_id' => 3,
            'suggested_price' => 5.49,
        ]);

        $admin = User::factory()->create(['role_id' => 1]);
        Sanctum::actingAs($admin);

        $response = $this->patchJson("api/fuel-price-suggestions/{$suggestion->id}/approve");

        $response->assertStatus(404)
            ->assertJson([
                'error' => 'Pending suggestion not found.',
            ]);
    }
}
