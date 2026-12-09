<?php

namespace Tests\Feature\Admin;

use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_tags(): void
    {
        $this->get('/admin/tags')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_tags(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/tags')->assertForbidden();
    }

    public function test_admin_can_view_tags_index(): void
    {
        $admin = User::factory()->admin()->create();
        Tag::factory()->count(3)->create();

        $this->actingAs($admin)
             ->get('/admin/tags')
             ->assertOk()
             ->assertViewIs('admin.tags.index');
    }

    public function test_admin_can_create_tag(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/tags', [
            'name' => 'Breaking News',
        ])->assertRedirect('/admin/tags');

        $this->assertDatabaseHas('tags', [
            'name' => 'Breaking News',
            'slug' => 'breaking-news',
        ]);
    }

    public function test_duplicate_name_generates_unique_slug(): void
    {
        $admin = User::factory()->admin()->create();
        Tag::factory()->create(['name' => 'Tech', 'slug' => 'tech']);

        $this->actingAs($admin)->post('/admin/tags', ['name' => 'Tech']);

        $this->assertDatabaseHas('tags', ['slug' => 'tech-2']);
    }

    public function test_admin_can_update_tag(): void
    {
        $admin = User::factory()->admin()->create();
        $tag = Tag::factory()->create(['name' => 'old', 'slug' => 'old']);

        $this->actingAs($admin)->patch("/admin/tags/{$tag->id}", ['name' => 'new']);

        $tag->refresh();
        $this->assertEquals('new', $tag->name);
        $this->assertEquals('new', $tag->slug);
    }

    public function test_unchanged_name_keeps_slug(): void
    {
        $admin = User::factory()->admin()->create();
        $tag = Tag::factory()->create(['name' => 'tech', 'slug' => 'tech']);

        $this->actingAs($admin)->patch("/admin/tags/{$tag->id}", ['name' => 'tech']);

        $this->assertEquals('tech', $tag->fresh()->slug);
    }

    public function test_admin_can_delete_tag(): void
    {
        $admin = User::factory()->admin()->create();
        $tag = Tag::factory()->create();

        $this->actingAs($admin)
             ->delete("/admin/tags/{$tag->id}")
             ->assertRedirect('/admin/tags');

        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
    }

    public function test_tag_requires_name(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
             ->post('/admin/tags', [])
             ->assertSessionHasErrors('name');
    }

    // don't forget to update it with a new test when implement the articles
    
    // test_deleting_tag_detaches_from_articles
}
