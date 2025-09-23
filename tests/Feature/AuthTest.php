<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Database\Seeders\RolesTableSeeder;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesTableSeeder::class);
    }

    public function test_user_can_register_succefully(): void
    {
        $userData = [
            'name' => 'Maria da Silva',
            'email' => 'mariasilva@gmail.com',
            'password' => 'Silv@Maria/',
            'password_confirmation' => 'Silv@Maria/',
            'phone' => '999843367',
            'cpf' => '022.765.890-50',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'message',
                    'token',
                ]);

        $this->assertDatabaseHas('users', [
            'name' => 'Maria da Silva',
            'email' => 'mariasilva@gmail.com',
            'role_id' => 2,
        ]);
    }
}
