<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleChangeRequestTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\StatusSeeder::class);
    }

    public function test_user_can_submit_role_change_request_successfully(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $payload = [
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
        ];

        $response = $this->postJson('api/role-requests/submit', $payload);

        $response->assertStatus(201);

        $this->assertDatabaseHas('role_change_requests', [
            'user_id' => $user->id,
            'phone' => '11999999999',
            'cpf' => '12345678901',
            'status_id' => 1,
        ]);
    }
}
