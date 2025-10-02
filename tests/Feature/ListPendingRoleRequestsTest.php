<?php

namespace Tests\Feature;

use App\Models\RoleChangeRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ListPendingRoleRequestsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\StatusSeeder::class);
    }

    public function test_admin_can_list_pending_role_requests(): void
    {
        $admin = User::factory()->create(['role_id' => 1]);
        $user = User::factory()->create(['role_id' => 2]);

        RoleChangeRequest::factory()->create([
            'user_id' => $user->id,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
            'status_id' => 1,
        ]);

        Sanctum::actingAs($admin);

        $response = $this->getJson('api/role-requests/pending');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [],
            ])
            ->assertJsonCount(1, 'data');
    }

    public function test_non_admin_cannot_list_pending_role_requests(): void
    {
        $user = User::factory()->create(['role_id' => 2]);

        Sanctum::actingAs($user);

        $response = $this->getJson('api/role-requests/pending');

        $response->assertStatus(403)
            ->assertJson([
                'error' => 'Unauthorized.',
            ]);
    }

    public function test_guest_cannot_list_pending_role_requests(): void
    {
        $response = $this->getJson('api/role-requests/pending');

        $response->assertStatus(401);
    }
}
