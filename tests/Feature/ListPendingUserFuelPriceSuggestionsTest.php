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

class ListPendingUserFuelPriceSuggestionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_collaborator_can_list_pending_fuel_price_suggestions(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);
        Sanctum::actingAs($collaborator);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $fuelPrice = FuelPrice::where('fuel_id', $fuel->id)
            ->where('station_id', $station->id)
            ->first();

        FuelPriceSuggestion::factory()->create([
            'user_id' => $collaborator->id,
            'fuel_price_id' => $fuelPrice->id,
            'status_id' => 1,
            'suggested_price' => 5.49,
        ]);

        $response = $this->getJson('api/fuel-price-suggestions/pending');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [],
            ])
            ->assertJsonCount(1, 'data');
    }

    public function test_non_collaborator_cannot_list_pending_fuel_price_suggestions(): void
    {
        $user = User::factory()->create(['role_id' => 2]);

        Sanctum::actingAs($user);

        $response = $this->getJson('api/fuel-price-suggestions/pending');

        $response->assertStatus(403)
            ->assertJson([
                'error' => 'Unauthorized.',
            ]);
    }

    public function test_guest_cannot_list_pending_fuel_price_suggestions(): void
    {
        $response = $this->getJson('api/fuel-price-suggestions/pending');

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }
}
