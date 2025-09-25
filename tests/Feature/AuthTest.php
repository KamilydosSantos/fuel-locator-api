<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Database\Seeders\RolesTableSeeder;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Facades\Auth;

class AuthTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesTableSeeder::class);
    }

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

        $this->assertDatabaseHas('users', [
            'email' => $userData['email'],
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
        
        $userData= [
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
        $userData= [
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

        $userData= [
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

    public function test_user_can_logout_successfully(): void
    {
        $user = User::factory()->create();
        
        $token = $user->createToken('test_token')->plainTextToken;
        
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('api/logout');
                         
        $response->assertStatus(200);

        Auth::guard('sanctum')->forgetUser();
        
        $user_protected_route = $this->withHeader('Authorization', 'Bearer ' . $token)
                                     ->getJson('api/user');
                                     
        $user_protected_route->assertStatus(401); 
        
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);
    }
}
