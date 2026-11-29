<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_name_and_phone(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch('/profile', [
            'firstname' => 'Updated',
            'lastname'  => 'Name',
            'username'  => $user->username,
            'email'     => $user->email,
            'phone'     => '+20 100 999 8877',
            'bio'       => 'I write about Egypt.',
        ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id'       => $user->id,
            'firstname'=> 'Updated',
            'lastname' => 'Name',
            'phone'    => '+20 100 999 8877',
        ]);
    }

    public function test_user_can_change_password(): void
    {
        $user = User::factory()->create(['password' => 'OldPass123']);

        $this->actingAs($user)->patch('/profile', [
            'firstname' => $user->firstname,
            'lastname'  => $user->lastname,
            'username'  => $user->username,
            'email'     => $user->email,
            'password'  => 'NewPass456',
            'password_confirmation' => 'NewPass456',
        ]);

        $this->assertTrue(Hash::check('NewPass456', $user->fresh()->password));
    }

    public function test_blank_password_keeps_current_one(): void
    {
        $user = User::factory()->create(['password' => 'OldPass123']);

        // Sends an HTTP PATCH request to /profile with form/request payload data
        $this->actingAs($user)->patch('/profile', [
            'firstname' => $user->firstname,
            'lastname'  => $user->lastname,
            'username'  => $user->username,
            'email'     => $user->email,
            'password'  => '',
            'password_confirmation' => '',
        ]);

        $this->assertTrue(Hash::check('OldPass123', $user->fresh()->password));
    }

    public function test_username_must_be_unique_except_own(): void
    {
        $userA = User::factory()->create(['username' => 'userA']);
        $userB = User::factory()->create(['username' => 'userB']);

        $response = $this->actingAs($userA)->patch('/profile', [
            'firstname' => $userA->firstname,
            'lastname'  => $userA->lastname,
            'username'  => 'userB',
            'email'     => $userA->email,
        ]);

        $response->assertSessionHasErrors('username');
    }

    public function test_same_username_still_valid(): void
    {
        $user = User::factory()->create(['username' => 'original']);

        $response = $this->actingAs($user)->patch('/profile', [
            'firstname' => $user->firstname,
            'lastname'  => $user->lastname,
            'username'  => 'original', // same value
            'email'     => $user->email,
        ]);

        $response->assertSessionHasNoErrors();
    }

    public function test_avatar_upload_replaces_old_file(): void
    {

        $oldAvatar = UploadedFile::fake()->image('old.jpg');
        $newAvatar = UploadedFile::fake()->image('new.jpg');

        $oldPath = Storage::disk('public')->putFileAs('avatars', $oldAvatar, 'old.jpg');


        $user = User::factory()->create(['avatar' => $oldPath]);
        $this->actingAs($user)->patch('/profile', [
            'firstname' => $user->firstname,
            'lastname'  => $user->lastname,
            'username'  => $user->username,
            'email'     => $user->email,
            'avatar'    => $newAvatar,
        ]);


        $fresh = $user->fresh();


        $this->assertNotEquals('avatars/old.jpg', $fresh->avatar);

        Storage::disk('public')->assertMissing('avatars/old.jpg');
        Storage::disk('public')->assertExists($fresh->avatar);

        // Clean up the newly created file from the real disk
        Storage::disk('public')->delete($fresh->avatar);
    }

}
