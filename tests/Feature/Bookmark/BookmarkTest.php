<?php

namespace Tests\Feature\Bookmark;

use App\Models\Article;
use App\Models\Bookmark;
use App\Models\BookmarkGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookmarkTest extends TestCase
{
    use RefreshDatabase;


    public function test_guest_cannot_bookmark(): void
    {
        $article = Article::factory()->published()->create();

        $this->post("/articles/{$article->slug}/bookmark")
             ->assertRedirect('/login');

        $this->assertDatabaseCount('bookmarks', 0);
    }

    public function test_unverified_user_cannot_bookmark(): void
    {
        $user = User::factory()->create();
        $article = Article::factory()->published()->create();

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/bookmark")
             ->assertForbidden();

        $this->assertDatabaseCount('bookmarks', 0);
    }


    public function test_verified_user_can_bookmark(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/bookmark")
             ->assertRedirect();

        $this->assertDatabaseHas('bookmarks', [
            'user_id'    => $user->id,
            'article_id' => $article->id,
        ]);
    }

    public function test_toggle_removes_existing_bookmark(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();
        Bookmark::factory()->create([
            'user_id'    => $user->id,
            'article_id' => $article->id,
        ]);

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/bookmark");

        $this->assertDatabaseCount('bookmarks', 0);
    }


    public function test_user_can_bookmark_to_own_group(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $group = BookmarkGroup::factory()->create(['user_id' => $user->id]);
        $article = Article::factory()->published()->create();

        $this->actingAs($user)->post("/articles/{$article->slug}/bookmark", [
            'bookmark_group_id' => $group->id,
        ]);

        $this->assertDatabaseHas('bookmarks', [
            'user_id'           => $user->id,
            'article_id'        => $article->id,
            'bookmark_group_id' => $group->id,
        ]);
    }

    public function test_cannot_bookmark_to_other_users_group(): void
    {
        $userA = User::factory()->create(['email_verified_at' => now()]);
        $userB = User::factory()->create();
        $groupB = BookmarkGroup::factory()->create(['user_id' => $userB->id]);
        $article = Article::factory()->published()->create();

        $this->actingAs($userA)
             ->post("/articles/{$article->slug}/bookmark", [
                 'bookmark_group_id' => $groupB->id,
             ])
             // Session errors (Illuminate\Support\ViewErrorBag) are automatically populated when a Form Request (rules()) or $request->validate(...) throws a ValidationException
             ->assertForbidden();

        $this->assertDatabaseCount('bookmarks', 0);
    }

    public function test_invalid_group_id_rejected(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/bookmark", [
                 'bookmark_group_id' => 99999,
             ])
             ->assertSessionHasErrors('bookmark_group_id');

        $this->assertDatabaseCount('bookmarks', 0);
    }


    public function test_owner_can_move_bookmark_to_group(): void
    {
        $user = User::factory()->create();
        $group = BookmarkGroup::factory()->create(['user_id' => $user->id]);
        $bookmark = Bookmark::factory()->create([
            'user_id'           => $user->id,
            'bookmark_group_id' => null,
        ]);

        $this->actingAs($user)
             ->patch("/bookmarks/{$bookmark->id}/move", [
                 'bookmark_group_id' => $group->id,
             ])
             ->assertRedirect();

        $this->assertEquals($group->id, $bookmark->fresh()->bookmark_group_id);
    }

    public function test_non_owner_cannot_move_bookmark(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $group = BookmarkGroup::factory()->create(['user_id' => $other->id]);
        $bookmark = Bookmark::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
             ->patch("/bookmarks/{$bookmark->id}/move", [
                 'bookmark_group_id' => $group->id,
             ])
             ->assertForbidden();
    }

    public function test_cannot_move_bookmark_to_other_users_group(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $groupB = BookmarkGroup::factory()->create(['user_id' => $userB->id]);
        $bookmark = Bookmark::factory()->create(['user_id' => $userA->id]);

        $this->actingAs($userA)
             ->patch("/bookmarks/{$bookmark->id}/move", [
                 'bookmark_group_id' => $groupB->id,
             ])
             ->assertForbidden();

        $this->assertNull($bookmark->fresh()->bookmark_group_id);
    }

    public function test_move_to_null_uncategorizes_bookmark(): void
    {
        $user = User::factory()->create();
        $group = BookmarkGroup::factory()->create(['user_id' => $user->id]);
        $bookmark = Bookmark::factory()->create([
            'user_id'           => $user->id,
            'bookmark_group_id' => $group->id,
        ]);

        $this->actingAs($user)
             ->patch("/bookmarks/{$bookmark->id}/move", [
                 'bookmark_group_id' => null,
             ]);

        $this->assertNull($bookmark->fresh()->bookmark_group_id);
    }


    public function test_owner_can_delete_bookmark(): void
    {
        $user = User::factory()->create();
        $bookmark = Bookmark::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
             ->delete("/bookmarks/{$bookmark->id}")
             ->assertRedirect();

        $this->assertDatabaseMissing('bookmarks', ['id' => $bookmark->id]);
    }

    public function test_non_owner_cannot_delete_bookmark(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $bookmark = Bookmark::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
             ->delete("/bookmarks/{$bookmark->id}")
             ->assertForbidden();

        $this->assertDatabaseHas('bookmarks', ['id' => $bookmark->id]);
    }

    public function test_guest_cannot_delete_bookmark(): void
    {
        $bookmark = Bookmark::factory()->create();

        $this->delete("/bookmarks/{$bookmark->id}")
             ->assertRedirect('/login');

        $this->assertDatabaseHas('bookmarks', ['id' => $bookmark->id]);
    }
}
