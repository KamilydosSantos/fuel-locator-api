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

    public function test_user_cannot_register_with_a_duplicate_email(): void
    {
        User::factory()->create([
            'email' => 'emailDuplicado@gmail.com',
        ]);

        $userData = [
            'name' => 'Teste email duplicado',
            'email' => 'emailDuplicado@gmail.com',
            'password' => 'Duuplicado123',
            'password_confirmation' => 'Duuplicado123',
            'phone' => '9998556789',
            'cpf' => '044.729.730-45',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }

    public function test_user_cannot_register_with_invalid_email(): void
    {
        $userData = [
            'name' => 'Teste email inválido',
            'email' => 'emailInvalido.com',
            'password' => 'invalido123',
            'password_confirmation' => 'invalido123',
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }

    public function test_user_cannot_register_with_short_password(): void
    {
        $userData= [
            'name' => 'Teste senha curta',
            'email' => 'senha_curta@gmail.com',
            'password' => 'senha',
            'password_confirmation' => 'senha',
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['password']);
    }
}
