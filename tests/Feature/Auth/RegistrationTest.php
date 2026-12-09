<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    
    // $this refers to the current instance of your test class, which inherits from Laravel’s Tests\TestCase

    use RefreshDatabase;

    public function test_web_user_can_register(): void
    {
        $response = $this->post('/register', [
            'firstname' => 'Ali',
            'lastname'  => 'Hassan',
            'username'  => 'alihassan',
            'email'     => 'ali@cairotimes.io',
            'password'  => 'Secret123',
            'password_confirmation' => 'Secret123',
        ]);
        // assert == comfirm!

        $response->assertRedirect(route('verification.notice'));

        // Verifies the user is logged in via the session guard after registration
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', ['email' => 'ali@cairotimes.io']);
    }

    public function test_registration_requires_valid_data(): void
    {
        $response = $this->post('/register', []);
        $response->assertSessionHasErrors(['firstname', 'email', 'password']);
    }

    public function test_api_user_can_register_and_receives_token(): void
    {
        $response = $this->postJson('/api/register', [
            'firstname' => 'Sara',
            'lastname'  => 'Ahmed',
            'username'  => 'saraahmed',
            'email'     => 'sara@cairotimes.io',
            'password'  => 'Secret123',
            'password_confirmation' => 'Secret123',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['user', 'token']);

        $this->assertDatabaseHas('users', ['email' => 'sara@cairotimes.io']);
        $this->assertDatabaseHas('personal_access_tokens', ['name' => 'web']);
    }
}
