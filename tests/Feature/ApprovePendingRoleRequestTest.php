<?php

namespace Tests\Feature;

use App\Models\RoleChangeRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApprovePendingRoleRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\StatusSeeder::class);
    }

    public function test_admin_can_approve_pending_request(): void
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

        $response = $this->patchJson("api/role-requests/{$pendingRequest->id}/approve");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $pendingRequest->id,
                    'status_id' => 2,
                ],
            ]);

        $this->assertDatabaseHas('role_change_requests', [
            'id' => $pendingRequest->id,
            'status_id' => 2,
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role_id' => 3,
        ]);
    }

    public function test_admin_cannot_approve_request_if_not_pending(): void
    {
        $admin = User::factory()->create(['role_id' => 1]);
        $user = User::factory()->create(['role_id' => 2]);

        $pendingRequest = RoleChangeRequest::factory()->create([
            'user_id' => $user->id,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
            'status_id' => 2,
        ]);

        Sanctum::actingAs($admin);

        $response = $this->patchJson("api/role-requests/{$pendingRequest->id}/approve");

        $response->assertStatus(404)
            ->assertJson([
                'error' => 'Pending request not found.',
            ]);
    }

    public function test_non_admin_cannot_approve_pending_request(): void
    {
        $user = User::factory()->create(['role_id' => 2]);

        $pendingRequest = RoleChangeRequest::factory()->create([
            'user_id' => $user->id,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
            'status_id' => 1,
        ]);

        Sanctum::actingAs($user);

        $response = $this->patchJson("api/role-requests/{$pendingRequest->id}/approve");

        $response->assertStatus(403)
            ->assertJson([
                'error' => 'Unauthorized.',
            ]);
    }

    public function test_admin_cannot_approve_non_existent_pending_request(): void
    {
        $admin = User::factory()->create(['role_id' => 1]);

        $nonExistentId = 9999;

        Sanctum::actingAs($admin);

        $response = $this->patchJson("api/role-requests/{$nonExistentId}/approve");

        $response->assertStatus(404)
            ->assertJson([
                'error' => 'Pending request not found.',
            ]);
    }

    public function test_guest_cannot_approve_pending_request(): void
    {
        $user = User::factory()->create(['role_id' => 2]);

        $pendingRequest = RoleChangeRequest::factory()->create([
            'user_id' => $user->id,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
            'status_id' => 1,
        ]);

        $response = $this->patchJson("api/role-requests/{$pendingRequest->id}/approve");

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }
}
