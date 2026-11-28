<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_reset_email_and_reset_password(): void
    {
        $user = User::factory()->create();

        // Open forgot-password page.
        $this->get(route('password.request'))
             // expects HTTP 200.
            ->assertOk();

        // Submit the email address.
        $this->post(route('password.email'), [
            'email' => $user->email,
        ])->assertRedirect();

        $user->refresh();

        $this->assertNotNull($user->password_reset_token);
        $this->assertNotNull($user->password_reset_expires);

        // Confirm that the reset email job was queued.
        $this->assertDatabaseCount('jobs', 1);

        // Process the actual queued job.
        $this->artisan('queue:work', [
            '--once' => true,
            '--stop-when-empty' => true,
        ])->assertExitCode(0);

        $this->assertDatabaseCount('jobs', 0);

        // Read the generated reset email from the Laravel log.
        $log = file_get_contents(storage_path('logs/laravel.log'));

        $this->assertStringContainsString(
            'reset-password',
            $log
        );

        // Extract the reset token from the emailed URL.
        preg_match(
            '~reset-password/([A-Za-z0-9]+)~',
            $log,
            $matches
        );

        $this->assertNotEmpty($matches[1]);

        $token = $matches[1];

        // Open the actual reset link.
        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        $this->get($resetUrl)->assertOk();

        // Submit the new password.
        $newPassword = 'NewPassword123!';

        $this->post(route('password.update'), [
            'email' => $user->email,
            'token' => $token,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ])->assertRedirect();

        $user->refresh();

        $this->assertTrue(
            Hash::check($newPassword, $user->password)
        );

        $this->assertNull($user->password_reset_token);
        $this->assertNull($user->password_reset_expires);
    }

    public function test_unknown_email_does_not_create_a_reset_job(): void
    {
        $this->post(route('password.email'), [
            'email' => 'unknown@example.com',
        ])->assertRedirect();

        $this->assertDatabaseCount('jobs', 0);
    }

    public function test_password_cannot_be_reset_with_invalid_token(): void
    {
        $user = User::factory()->create([
            'password_reset_token' => hash('sha256', 'correct-token'),
            'password_reset_expires' => now()->addMinutes(15),
        ]);

        $originalPassword = $user->password;

        $this->post(route('password.update'), [
            'email' => $user->email,
            'token' => 'wrong-token',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect();

        $this->assertSame(
            $originalPassword,
            $user->fresh()->password
        );
    }

    public function test_password_cannot_be_reset_with_expired_token(): void
    {
        $token = Str::random(64);

        $user = User::factory()->create([
            'password_reset_token' => hash('sha256', $token),
            'password_reset_expires' => now()->subMinute(),
        ]);

        $originalPassword = $user->password;

        $this->post(route('password.update'), [
            'email' => $user->email,
            'token' => $token,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect();

        $this->assertSame(
            $originalPassword,
            $user->fresh()->password
        );
    }

    public function test_password_reset_request_is_rate_limited(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 6; $i++) {
            $this->post(route('password.email'), [
                'email' => $user->email,
            ]);
        }

        $this->post(route('password.email'), [
            'email' => $user->email,
        ])->assertTooManyRequests();
    }

    public function test_password_reset_rejects_mismatched_password_confirmation(): void
    {
        $token = Str::random(64);

        $user = User::factory()->create([
            'password_reset_token' => hash('sha256', $token),
            'password_reset_expires' => now()->addMinutes(15),
        ]);

        $originalPassword = $user->password;

        $this->post(route('password.update'), [
            'email' => $user->email,
            'token' => $token,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'DifferentPassword123!',
        ])->assertSessionHasErrors('password');

        $this->assertSame(
            $originalPassword,
            $user->fresh()->password
        );
    }
}
