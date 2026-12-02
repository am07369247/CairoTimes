<?php

namespace Tests\Feature\Bookmark;

use App\Models\Bookmark;
use App\Models\BookmarkGroup;
use App\Models\User;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookmarkGroupTest extends TestCase
{
    use RefreshDatabase;


    public function test_guest_cannot_access_bookmark_groups(): void
    {
        $this->get('/bookmark-groups')->assertRedirect('/login');
    }

    public function test_unverified_user_cannot_access_bookmark_groups(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/bookmark-groups')->assertForbidden();
    }

    public function test_user_sees_only_own_groups(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $other = User::factory()->create();

        BookmarkGroup::factory()->create(['user_id' => $user->id, 'name' => 'My Group']);
        BookmarkGroup::factory()->create(['user_id' => $other->id, 'name' => 'Other Group']);

        $this->actingAs($user)
             ->get('/bookmark-groups')
             ->assertOk()
             ->assertSee('My Group')
             ->assertDontSee('Other Group');
    }

    public function test_index_shows_uncategorized_bookmarks(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create(['title' => 'Uncategorized Item']);
        Bookmark::factory()->create([
            'user_id'           => $user->id,
            'article_id'        => $article->id,
            'bookmark_group_id' => null,
        ]);

        $this->actingAs($user)
             ->get('/bookmark-groups')
             ->assertSee('Uncategorized Item');
    }


    public function test_user_can_create_group(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)->post('/bookmark-groups', [
            'name'        => 'Read Later',
            'description' => 'Articles for later',
        ])->assertRedirect('/bookmark-groups');

        $this->assertDatabaseHas('bookmark_groups', [
            'user_id'     => $user->id,
            'name'        => 'Read Later',
            'description' => 'Articles for later',
        ]);
    }

    public function test_create_requires_name(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
             ->post('/bookmark-groups', ['name' => ''])
             ->assertSessionHasErrors('name');
    }


    public function test_owner_can_view_group(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $group = BookmarkGroup::factory()->create([
            'user_id' => $user->id,
            'name'    => 'My Group',
        ]);

        $this->actingAs($user)
             ->get("/bookmark-groups/{$group->id}")
             ->assertOk()
             ->assertSee('My Group');
    }

    public function test_non_owner_cannot_view_group(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $group = BookmarkGroup::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
             ->get("/bookmark-groups/{$group->id}")
             ->assertForbidden();
    }


    public function test_owner_can_update_group(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $group = BookmarkGroup::factory()->create([
            'user_id' => $user->id,
            'name'    => 'Old Name',
        ]);

        $this->actingAs($user)->patch("/bookmark-groups/{$group->id}", [
            'name'        => 'New Name',
            'description' => 'Updated',
        ]);

        $group->refresh();
        $this->assertEquals('New Name', $group->name);
        $this->assertEquals('Updated', $group->description);
    }

    public function test_non_owner_cannot_update_group(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $group = BookmarkGroup::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
             ->patch("/bookmark-groups/{$group->id}", ['name' => 'Hijacked'])
             ->assertForbidden();

        $this->assertNotEquals('Hijacked', $group->fresh()->name);
    }

    public function test_update_requires_name(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $group = BookmarkGroup::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
             ->patch("/bookmark-groups/{$group->id}", ['name' => ''])
             ->assertSessionHasErrors('name');
    }


    public function test_owner_can_delete_group(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $group = BookmarkGroup::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
             ->delete("/bookmark-groups/{$group->id}")
             ->assertRedirect('/bookmark-groups');

        $this->assertDatabaseMissing('bookmark_groups', ['id' => $group->id]);
    }

    public function test_non_owner_cannot_delete_group(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $group = BookmarkGroup::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
             ->delete("/bookmark-groups/{$group->id}")
             ->assertForbidden();

        $this->assertDatabaseHas('bookmark_groups', ['id' => $group->id]);
    }

    public function test_deleting_group_nulls_bookmark_group_id(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $group = BookmarkGroup::factory()->create(['user_id' => $user->id]);
        $bookmark = Bookmark::factory()->create([
            'user_id'           => $user->id,
            'bookmark_group_id' => $group->id,
        ]);

        $this->actingAs($user)->delete("/bookmark-groups/{$group->id}");

        $this->assertNull($bookmark->fresh()->bookmark_group_id);
        $this->assertDatabaseHas('bookmarks', ['id' => $bookmark->id]);
    }
}
