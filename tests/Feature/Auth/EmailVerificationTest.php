<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_receive_and_complete_email_verification(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $this->actingAs($user);

        // Request a verification email.
        $this->post(route('verification.send'))
            ->assertRedirect();

        $user->refresh();

        $this->assertNotNull($user->email_verification_token);
        $this->assertNotNull($user->email_verification_expires);

        // Confirm that the verification job is in the database queue.
        $this->assertDatabaseCount('jobs', 1);

        // Clear stale log entries before processing the new email job.
        file_put_contents(storage_path('logs/laravel.log'), '');

        // Process the actual queued job.
        $this->artisan('queue:work', [
            '--once' => true,
            '--stop-when-empty' => true,
            // confirm success!
        ])->assertExitCode(0);

        // The queued job should have been processed.
        $this->assertDatabaseCount('jobs', 0);

        // Retrieve the generated email from the log.
        // requires MAIL_MAILER=log in the test environment)
        // quoted_printable_decode removes /n appended at each line of log so prevent taking part of a token and leave the rest!
        $log = quoted_printable_decode(file_get_contents(storage_path('logs/laravel.log')));

        $this->assertStringContainsString(
            'Verify Email Address',
            $log
        );

        // Extract the raw token from the stored verification email URL.
        // (preg_match(..., $matches)): PHP fills $matches as an array with the actual matched strings
        // it can be any name else $matches!
        preg_match(
            '~email/verify/[^/\s]+/([A-Za-z0-9]+)~',
            $log,
            $matches
        );

        $this->assertNotEmpty($matches[1]);

        $token = $matches[1];

        // Open the actual verification link.
        $url = route('verification.verify', [
            'user' => $user->username,
            'token' => $token,
        ]);

        $this->get($url)->assertRedirect();

        // $user was fetched or created in memory before $this->get($url) ran. The controller/action updated the row in the database, not the PHP $user object already sitting in memory in your test method.
        $user->refresh();

        $this->assertNotNull($user->email_verified_at);
        $this->assertNull($user->email_verification_token);
        $this->assertNull($user->email_verification_expires);
    }

    public function test_user_cannot_verify_email_with_invalid_token(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
            'email_verification_token' => hash('sha256', 'correct-token'),
            'email_verification_expires' => now()->addHour(),
        ]);

        $this->actingAs($user);

        $url = route('verification.verify', [
            'user' => $user->username,
            'token' => 'wrong-token',
        ]);

        $this->get($url)->assertRedirect();

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_user_cannot_verify_email_with_expired_token(): void
    {
        $token = Str::random(64);

        $user = User::factory()->create([
            'email_verified_at' => null,
            'email_verification_token' => hash('sha256', $token),
            'email_verification_expires' => now()->subMinute(),
        ]);

        $this->actingAs($user);

        $url = route('verification.verify', [
            'user' => $user->username,
            'token' => $token,
        ]);

        $this->get($url)->assertRedirect();

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_already_verified_user_does_not_receive_another_email(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user);

        $this->post(route('verification.send'))
            ->assertRedirect();

        $this->assertDatabaseCount('jobs', 0);
    }

    public function test_verification_resend_is_rate_limited(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $this->actingAs($user);

        for ($i = 0; $i < 6; $i++) {
            $this->post(route('verification.send'));
        }

        $this->post(route('verification.send'))
            ->assertTooManyRequests();
    }
}
