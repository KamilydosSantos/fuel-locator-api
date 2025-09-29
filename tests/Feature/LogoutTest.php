<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_user_can_logout_successfully(): void
    {
        $user = User::factory()->create();

        $token = $user->createToken('test_token')->plainTextToken;

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('api/logout');

        $response->assertStatus(200);

        Auth::guard('sanctum')->forgetUser();

        $user_protected_route = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('api/user');

        $user_protected_route->assertStatus(401);

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);
    }

    public function test_user_cannot_logout_without_authentication_token(): void
    {
        $response = $this->postJson('/api/logout');

        $response->assertStatus(401)
            ->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_user_cannot_logout_with_invalid_or_non_existent_token(): void
    {
        $invalidToken = 'a-simple-fake-token-string';

        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$invalidToken,
        ])->postJson('/api/logout');

        $response->assertStatus(401)
            ->assertJson(['message' => 'Unauthenticated.']);
    }
}
