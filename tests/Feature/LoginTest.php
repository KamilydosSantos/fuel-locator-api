<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_user_can_login_successfully(): void
    {
        $password = $this->faker->password(8);

        $userData = User::factory()->create([
            'password' => bcrypt($password),
        ]);

        $loginData = [
            'email' => $userData->email,
            'password' => $password,
        ];

        $response = $this->postJson('/api/login', $loginData);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'token',
            ]);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('correct-password'),
        ]);

        $loginData = [
            'email' => $user->email,
            'password' => 'wrong-password',
        ];

        $response = $this->postJson('api/login', $loginData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'email' => 'Credenciais inválidas.',
            ]);
    }
}
