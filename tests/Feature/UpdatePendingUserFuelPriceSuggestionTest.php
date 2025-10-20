<?php

namespace Tests\Feature;

use App\Models\Fuel;
use App\Models\FuelPrice;
use App\Models\FuelPriceSuggestion;
use App\Models\Station;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UpdatePendingUserFuelPriceSuggestionTest extends TestCase
{
    use RefreshDatabase;

    public function test_collaborator_can_update_fuel_price_suggestion(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);
        Sanctum::actingAs($collaborator);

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

        $photo = UploadedFile::fake()->image('new_fuel.jpg');
        $newPrice = 2.29;

        $formData = [
            '_method' => 'PATCH',
            'suggested_price' => $newPrice,
            'photo' => $photo,
        ];

        $response = $this->postJson("api/fuel-price-suggestions/{$suggestion->id}", $formData);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Suggestion updated successfully.',
            ]);

        $this->assertDatabaseHas('fuel_price_suggestions', [
            'id' => $suggestion->id,
            'user_id' => $collaborator->id,
            'suggested_price' => $newPrice,
        ]);

        $updatedSuggestion = FuelPriceSuggestion::find($suggestion->id);
        $this->assertNotNull($updatedSuggestion->photo_path);
    }

    public function test_collaborator_can_update_only_price_of_fuel_price_suggestion(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);
        Sanctum::actingAs($collaborator);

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
            'photo_path' => 'suggestions/old_photo.jpg',
        ]);

        $newPrice = 2.29;

        $formData = [
            '_method' => 'PATCH',
            'suggested_price' => $newPrice,
        ];

        $response = $this->postJson("api/fuel-price-suggestions/{$suggestion->id}", $formData);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Suggestion updated successfully.',
            ]);

        $this->assertDatabaseHas('fuel_price_suggestions', [
            'id' => $suggestion->id,
            'user_id' => $collaborator->id,
            'suggested_price' => $newPrice,
            'photo_path' => 'suggestions/old_photo.jpg',
        ]);
    }

    public function test_collaborator_can_update_only_photo_of_fuel_price_suggestion(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);
        Sanctum::actingAs($collaborator);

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
            'photo_path' => 'suggestions/old_photo.jpg',
        ]);

        $newPhoto = UploadedFile::fake()->image('new_fuel.jpg');

        $formData = [
            '_method' => 'PATCH',
            'photo' => $newPhoto,
        ];

        $response = $this->postJson("api/fuel-price-suggestions/{$suggestion->id}", $formData);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Suggestion updated successfully.',
            ]);

        $updatedSuggestion = FuelPriceSuggestion::find($suggestion->id);
        $this->assertNotNull($updatedSuggestion->photo_path);
        $this->assertNotEquals('suggestions/old_photo.jpg', $updatedSuggestion->photo_path);

        $this->assertEquals(5.49, $updatedSuggestion->suggested_price);
    }

    public function test_non_collaborator_cannot_update_fuel_price_suggestion(): void
    {
        $user = User::factory()->create(['role_id' => 2]);
        Sanctum::actingAs($user);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $fuelPrice = FuelPrice::where('fuel_id', $fuel->id)
            ->where('station_id', $station->id)
            ->first();

        $suggestion = FuelPriceSuggestion::factory()->create([
            'user_id' => $user->id,
            'fuel_price_id' => $fuelPrice->id,
            'status_id' => 1,
            'suggested_price' => 5.49,
        ]);

        $photo = UploadedFile::fake()->image('new_fuel.jpg');
        $newPrice = 2.29;

        $formData = [
            '_method' => 'PATCH',
            'suggested_price' => $newPrice,
            'photo' => $photo,
        ];

        $response = $this->postJson("api/fuel-price-suggestions/{$suggestion->id}", $formData);

        $response->assertStatus(403)
            ->assertJson([
                'error' => 'Unauthorized.',
            ]);
    }

    public function test_guest_cannot_update_fuel_price_suggestion(): void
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

        $photo = UploadedFile::fake()->image('new_fuel.jpg');
        $newPrice = 2.29;

        $formData = [
            '_method' => 'PATCH',
            'suggested_price' => $newPrice,
            'photo' => $photo,
        ];

        $response = $this->postJson("api/fuel-price-suggestions/{$suggestion->id}", $formData);

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }

    public function test_collaborator_cannot_update_fuel_price_suggestion_if_not_owner(): void
    {
        $owner = User::factory()->create(['role_id' => 3]);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $fuelPrice = FuelPrice::where('fuel_id', $fuel->id)
            ->where('station_id', $station->id)
            ->first();

        $suggestion = FuelPriceSuggestion::factory()->create([
            'user_id' => $owner->id,
            'fuel_price_id' => $fuelPrice->id,
            'status_id' => 1,
            'suggested_price' => 5.49,
            'photo_path' => 'suggestions/old_photo.jpg',
        ]);

        $collaborator = User::factory()->create(['role_id' => 3]);
        Sanctum::actingAs($collaborator);

        $photo = UploadedFile::fake()->image('new_fuel.jpg');
        $newPrice = 2.29;

        $formData = [
            '_method' => 'PATCH',
            'suggested_price' => $newPrice,
            'photo' => $photo,
        ];

        $response = $this->postJson("api/fuel-price-suggestions/{$suggestion->id}", $formData);

        $response->assertStatus(403);

        $this->assertDatabaseHas('fuel_price_suggestions', [
            'id' => $suggestion->id,
            'user_id' => $owner->id,
            'suggested_price' => 5.49,
            'photo_path' => 'suggestions/old_photo.jpg',
        ]);
    }

    public function test_collaborator_cannot_update_fuel_price_suggestion_if_not_pending(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);
        Sanctum::actingAs($collaborator);

        $fuel = Fuel::factory()->create(['id' => 1]);
        $station = Station::factory()->create(['id' => 1]);

        $fuelPrice = FuelPrice::where('fuel_id', $fuel->id)
            ->where('station_id', $station->id)
            ->first();

        $suggestion = FuelPriceSuggestion::factory()->create([
            'user_id' => $collaborator->id,
            'fuel_price_id' => $fuelPrice->id,
            'status_id' => 2,
            'suggested_price' => 5.49,
        ]);

        $photo = UploadedFile::fake()->image('new_fuel.jpg');
        $newPrice = 2.29;

        $formData = [
            '_method' => 'PATCH',
            'suggested_price' => $newPrice,
            'photo' => $photo,
        ];

        $response = $this->postJson("api/fuel-price-suggestions/{$suggestion->id}", $formData);

        $response->assertStatus(422)
            ->assertJson([
                'error' => 'Only pending suggestions can be updated.',
            ]);
    }

    public function test_collaborator_cannot_update_fuel_price_suggestion_with_non_numeric_price(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);
        Sanctum::actingAs($collaborator);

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
            'photo_path' => 'suggestions/old_photo.jpg',
        ]);

        $formData = [
            '_method' => 'PATCH',
            'suggested_price' => 'abc',
        ];

        $response = $this->patchJson("/api/fuel-price-suggestions/{$suggestion->id}", $formData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['suggested_price']);
    }

    public function test_collaborator_cannot_update_fuel_price_suggestion_with_invalid_photo(): void
    {
        $collaborator = User::factory()->create(['role_id' => 3]);
        Sanctum::actingAs($collaborator);

        $fuel = Fuel::factory()->create();
        $station = Station::factory()->create();

        $fuelPrice = FuelPrice::factory()->create([
            'fuel_id' => $fuel->id,
            'station_id' => $station->id,
        ]);

        $suggestion = FuelPriceSuggestion::factory()->create([
            'user_id' => $collaborator->id,
            'fuel_price_id' => $fuelPrice->id,
            'status_id' => 1,
            'suggested_price' => 5.49,
            'photo_path' => 'suggestions/photo.jpg',
        ]);

        $invalidFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $formData = [
            'fuel_id' => $fuel->id,
            'station_id' => $station->id,
            'suggested_price' => 5.67,
            'photo' => $invalidFile,
        ];

        $response = $this->patchJson("/api/fuel-price-suggestions/{$suggestion->id}", $formData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['photo']);

        $largePhoto = UploadedFile::fake()->create('large_photo.jpg', 6000, 'image/jpeg');

        $formData = [
            'fuel_id' => $fuel->id,
            'station_id' => $station->id,
            'suggested_price' => 5.67,
            'photo' => $largePhoto,
        ];

        $response = $this->patchJson("/api/fuel-price-suggestions/{$suggestion->id}", $formData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['photo']);
    }
}
