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
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
            'status_id' => 1,
        ]);
    }

    public function test_user_cannot_submit_role_change_when_existing_requests_are_pending_or_approved(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $user->roleChangeRequests()->create([
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
            'status_id' => 1,
        ]);

        $payload = [
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
        ];

        $response = $this->postJson('api/role-requests/submit', $payload);

        $response->assertStatus(422)
            ->assertJson([
                'error' => 'Você já possui uma solicitação em andamento ou seu perfil já foi aprovado.',
            ]);

        $this->assertDatabaseCount('role_change_requests', 1);
    }

    public function test_user_cannot_submit_role_change_request_with_invalid_data(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [];

        $response = $this->postJson('api/role-requests/submit', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['phone', 'cpf']);

        $this->assertDatabaseCount('role_change_requests', 0);
    }

    public function test_ensure_guest_cannot_submit_role_change_request(): void
    {
        $payload = [
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
        ];

        $response = $this->postJson('api/role-requests/submit', $payload);

        $response->assertStatus(401);

        $this->assertDatabaseCount('role_change_requests', 0);
    }
}
