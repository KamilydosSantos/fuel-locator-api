<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\City;
use App\Models\Fuel;
use App\Models\FuelPrice;
use App\Models\Station;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListStationsInMapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Fuel::factory()->create(['id' => 1, 'name' => 'Gasolina Comum']);
        Fuel::factory()->create(['id' => 2, 'name' => 'Gasolina Aditivada']);
    }

    public function test_returns_stations_within_bounds_when_zoom_is_valid(): void
    {
        $city = City::factory()->create();
        $address = Address::factory()->create([
            'city_id' => $city->id,
            'latitude' => -30.05,
            'longitude' => -51.25,
        ]);

        $station = Station::factory()->create(['address_id' => $address->id]);

        FuelPrice::factory()->create([
            'station_id' => $station->id,
            'fuel_id' => 1,
            'price' => 5.49,
            'is_valid' => true,
        ]);

        $response = $this->getJson('/api/stations/map?fuel_id=1&bounds[north]=-30.0&bounds[south]=-30.1&bounds[east]=-51.2&bounds[west]=-51.3&zoom=14');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_returns_empty_result_when_no_stations_within_bounds(): void
    {
        $city = City::factory()->create();
        $address = Address::factory()->create([
            'city_id' => $city->id,
            'latitude' => -31.0,
            'longitude' => -52.0,
        ]);

        $station = Station::factory()->create(['address_id' => $address->id]);

        FuelPrice::factory()->create([
            'station_id' => $station->id,
            'fuel_id' => 1,
            'price' => 5.49,
            'is_valid' => true,
        ]);

        $response = $this->getJson('/api/stations/map?fuel_id=1&bounds[north]=-80.0&bounds[south]=-80.1&bounds[east]=-71.2&bounds[west]=-71.3&zoom=14');

        $response->assertStatus(200);
        $response->assertJsonCount(0, 'data');
    }
}
