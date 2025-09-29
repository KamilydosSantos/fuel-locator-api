<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ResetPasswordTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_user_can_reset_password_successfully(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test_user@email.com',
            'password' => bcrypt('old-password'),
        ]);

        $response = $this->postJson('api/forgot-password', [
            'email' => $user->email,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);

        $resetToken = null;

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use (&$resetToken) {
            $resetToken = $notification->token;

            return true;
        });

        $newPassword = 'new-password';

        $resetResponse = $this->postJson('api/reset-password', [
            'email' => $user->email,
            'token' => $resetToken,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);

        $resetResponse->assertStatus(200)
            ->assertJsonStructure(['message']);

        $this->assertTrue(Hash::check($newPassword, $user->fresh()->password));
    }

    public function test_user_cannot_reset_password_with_invalid_email(): void
    {
        Notification::fake();

        $response = $this->postJson('api/forgot-password', [
            'email' => 'invalid_email@email.com',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);

        Notification::assertNothingSent();
    }

    public function test_user_cannot_reset_password_with_invalid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test_user@email.com',
            'password' => bcrypt('old-password'),
        ]);

        $invalidToken = 'a-simple-fake-token-string';
        $newPassword = 'new-password123';

        $response = $this->postJson('api/reset-password', [
            'email' => $user->email,
            'token' => $invalidToken,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('email');

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_user_cannot_reset_password_with_mismatched_new_password(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test_user@email.com',
            'password' => bcrypt('old-password'),
        ]);

        $response = $this->postJson('api/forgot-password', [
            'email' => $user->email,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);

        $resetToken = null;

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use (&$resetToken) {
            $resetToken = $notification->token;

            return true;
        });

        $response = $this->postJson('api/reset-password', [
            'email' => $user->email,
            'token' => $resetToken,
            'password' => 'new-password',
            'password_confirmation' => 'diferent-password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('password');

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }
}
