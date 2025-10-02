<?php

namespace Tests\Feature;

use App\Models\RoleChangeRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ShowPendingRoleRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\StatusSeeder::class);
    }

    public function test_admin_can_view_pending_request(): void
    {
        $admin = User::factory()->create(['role_id' => 1]);
        $user = User::factory()->create(['role_id' => 2]);

        $pendingRequest = RoleChangeRequest::factory()->create([
            'user_id' => $user->id,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
            'status_id' => 1,
        ]);

        Sanctum::actingAs($admin);

        $response = $this->getJson("api/role-requests/pending/{$pendingRequest->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [],
            ])
            ->assertJson([
                'data' => [
                    'id' => $pendingRequest->id,
                    'phone' => '9998765432',
                    'cpf' => '123.456.789-90',
                    'status_id' => 1,
                ],
            ]);
    }

    public function test_admin_cannot_view_request_if_not_pending(): void
    {
        $admin = User::factory()->create(['role_id' => 1]);
        $user = User::factory()->create(['role_id' => 2]);

        $pendingRequest = RoleChangeRequest::factory()->create([
            'user_id' => $user->id,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
            'status_id' => 3,
        ]);

        Sanctum::actingAs($admin);

        $response = $this->getJson("api/role-requests/pending/{$pendingRequest->id}");

        $response->assertStatus(404)
            ->assertJson([
                'error' => 'Pending request not found.',
            ]);
    }

    public function test_non_admin_cannot_view_pending_request(): void
    {
        $user = User::factory()->create(['role_id' => 2]);

        $pendingRequest = RoleChangeRequest::factory()->create([
            'user_id' => $user->id,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
            'status_id' => 1,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson("api/role-requests/pending/{$pendingRequest->id}");

        $response->assertStatus(403)
            ->assertJson([
                'error' => 'Unauthorized.',
            ]);
    }

    public function test_admin_cannot_view_non_existent_pending_request(): void
    {
        $admin = User::factory()->create(['role_id' => 1]);

        Sanctum::actingAs($admin);

        $nonExistentId = 9999;

        $response = $this->getJson("api/role-requests/pending/{$nonExistentId}");

        $response->assertStatus(404)
            ->assertJson([
                'error' => 'Pending request not found.',
            ]);
    }

    public function test_guest_cannot_view_pending_request(): void
    {
        $user = User::factory()->create(['role_id' => 2]);

        $pendingRequest = RoleChangeRequest::factory()->create([
            'user_id' => $user->id,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
            'status_id' => 3,
        ]);

        $response = $this->getJson("api/role-requests/pending/{$pendingRequest->id}");

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }
}
