<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_user_can_register_succefully(): void
    {
        $password = $this->faker->password(8);

        $userData = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => $password,
            'password_confirmation' => $password,
            'phone' => '9998765432',
            'cpf' => '011.234.567-89',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'token',
            ]);

        unset($userData['password_confirmation']);
        unset($userData['password']);
        $this->assertDatabaseHas('users', [
            ...$userData,
            'role_id' => 2,
        ]);
    }

    public function test_user_cannot_register_with_a_duplicate_email(): void
    {
        $password = $this->faker->password(8);
        $email = $this->faker->unique()->safeEmail;

        User::factory()->create([
            'email' => $email,
        ]);

        $userData = [
            'name' => $this->faker->name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $password,
            'phone' => '9998765432',
            'cpf' => '011.234.567-89',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_user_cannot_register_with_invalid_email(): void
    {
        $password = $this->faker->password(8);

        $userData = [
            'name' => $this->faker->name,
            'email' => 'invalid_email.com',
            'password' => $password,
            'password_confirmation' => $password,
            'phone' => '9998765432',
            'cpf' => '011.234.567-89',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_user_cannot_register_with_short_password(): void
    {
        $password = '12345';

        $userData = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => $password,
            'password_confirmation' => $password,
            'phone' => '9998765432',
            'cpf' => '011.234.567-89',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_user_cannot_register_without_email(): void
    {
        $password = $this->faker->password(8);

        $userData = [
            'name' => $this->faker->name,
            'password' => $password,
            'password_confirmation' => $password,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_user_cannot_register_without_password(): void
    {
        $userData = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_user_cannot_register_without_name(): void
    {
        $password = $this->faker->password(8);

        $userData = [
            'email' => $this->faker->unique()->safeEmail,
            'password' => $password,
            'password_confirmation' => $password,
            'phone' => '9998765432',
            'cpf' => '123.456.789-90',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_user_cannot_register_with_mismatched_password(): void
    {
        $userData = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => $this->faker->password(8),
            'password_confirmation' => $this->faker->password(8),
            'phone' => '999843367',
            'cpf' => '022.765.890-50',
        ];

        $response = $this->postJson('api/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }
}
