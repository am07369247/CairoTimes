<?php

namespace Tests\Feature\Follow;

use App\Models\Follow;
use App\Models\User;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FollowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_follow(): void
    {
        $target = User::factory()->create();

        $this->post("/users/{$target->username}/follow")
             ->assertRedirect('/login');

        $this->assertDatabaseCount('follows', 0);
    }

    public function test_unverified_user_cannot_follow(): void
    {
        $user = User::factory()->create();
        $target = User::factory()->create();

        $this->actingAs($user)
             ->post("/users/{$target->username}/follow")
             ->assertForbidden();

        $this->assertDatabaseCount('follows', 0);
    }

    public function test_verified_user_can_follow(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $target = User::factory()->create();

        $this->actingAs($user)
             ->post("/users/{$target->username}/follow")
             ->assertRedirect();

        $this->assertDatabaseHas('follows', [
            'follower_id'  => $user->id,
            'following_id' => $target->id,
        ]);
    }

    public function test_user_cannot_follow_self(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
             ->post("/users/{$user->username}/follow")
             ->assertForbidden();

        $this->assertDatabaseCount('follows', 0);
    }

    public function test_toggle_unfollows_existing(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $target = User::factory()->create();
        Follow::factory()->create([
            'follower_id'  => $user->id,
            'following_id' => $target->id,
        ]);

        $this->actingAs($user)
             ->post("/users/{$target->username}/follow");

        $this->assertDatabaseCount('follows', 0);
    }

    public function test_follower_count_updates(): void
    {
        $author = User::factory()->create();
        $followers = User::factory()->count(3)->create();

        foreach ($followers as $follower) {
            Follow::factory()->create([
                'follower_id'  => $follower->id,
                'following_id' => $author->id,
            ]);
        }

        $this->assertEquals(3, $author->followers()->count());
    }

    public function test_following_count_updates(): void
    {
        $user = User::factory()->create();
        $authors = User::factory()->count(2)->create();

        foreach ($authors as $author) {
            Follow::factory()->create([
                'follower_id'  => $user->id,
                'following_id' => $author->id,
            ]);
        }

        $this->assertEquals(2, $user->following()->count());
    }

    public function test_deleting_user_cascades_follows(): void
    {
        $follower = User::factory()->create();
        $following = User::factory()->create();
        Follow::factory()->create([
            'follower_id'  => $follower->id,
            'following_id' => $following->id,
        ]);

        $follower->delete();

        $this->assertDatabaseCount('follows', 0);
    }
}
