<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Secret123'),
        ]);

        $response = $this->post('/login', [
            'email'    => $user->email,
            'password' => 'Secret123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_web_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Secret123'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email'    => $user->email,
            'password' => 'wrong',
        ]);

        $response->assertRedirect('/login');

        // This checks whether Laravel returned a validation error for the email field.
        $response->assertSessionHasErrors('email');

        // Checks that no user is authenticated.
        $this->assertGuest();
    }

    public function test_api_user_can_login_and_receives_token(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Secret123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email'    => $user->email,
            'password' => 'Secret123',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['user', 'token']);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);
    }

    public function test_web_user_can_logout(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_api_user_can_logout_and_token_is_revoked(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('web')->plainTextToken;

        // Make sure the personal_access_tokens table contains exactly 1 record.
        $this->assertDatabaseCount('personal_access_tokens', 1);

        // Sends a POST request to /api/logout with the user's Bearer authentication token and stores the API response in $response.
        $response = $this->withToken($token)->postJson('/api/logout');

        $response->assertSuccessful();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        $user = User::factory()->create();

        // Clear the rate limiter for this user's email and IP address.
        $key = Str::transliterate(
            Str::lower($user->email) . '|127.0.0.1'
        );

        RateLimiter::clear($key);

        // Make five failed login attempts.
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email'    => $user->email,
                'password' => 'wrong',
            ]);
        }

        // The sixth attempt should be blocked.
        $response = $this->post('/login', [
            'email'    => $user->email,
            'password' => 'wrong',
        ]);

        $response->assertStatus(429);
    }
}
