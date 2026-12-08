<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleManagementTest extends TestCase
{
    use RefreshDatabase;

    // ═══ AUTH ═══

    public function test_guest_cannot_access_admin_articles(): void
    {
        $this->get('/admin/articles')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_admin_articles(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/articles')->assertForbidden();
    }

    public function test_admin_can_view_articles_index(): void
    {
        $admin = User::factory()->admin()->create();
        Article::factory()->count(3)->create();

        $this->actingAs($admin)
             ->get('/admin/articles')
             ->assertOk()
             ->assertViewIs('admin.articles.index');
    }

    // ═══ INDEX ═══

    public function test_index_shows_all_statuses(): void
    {
        $admin = User::factory()->admin()->create();
        Article::factory()->published()->create(['title' => 'Pub Article']);
        Article::factory()->create(['title' => 'Draft Article', 'status' => 'draft']);
        Article::factory()->create(['title' => 'Archived Article', 'status' => 'archived']);

        $this->actingAs($admin)
             ->get('/admin/articles')
             ->assertSee('Pub Article')
             ->assertSee('Draft Article')
             ->assertSee('Archived Article');
    }

    public function test_index_filters_by_status(): void
    {
        $admin = User::factory()->admin()->create();
        Article::factory()->published()->create(['title' => 'Published One']);
        Article::factory()->create(['title' => 'Draft One', 'status' => 'draft']);

        $this->actingAs($admin)
             ->get('/admin/articles?status=published')
             ->assertSee('Published One')
             ->assertDontSee('Draft One');
    }

    public function test_index_filters_by_category(): void
    {
        $admin = User::factory()->admin()->create();
        $catA = Category::factory()->create();
        $catB = Category::factory()->create();
        Article::factory()->create(['title' => 'In A', 'category_id' => $catA->id]);
        Article::factory()->create(['title' => 'In B', 'category_id' => $catB->id]);

        $this->actingAs($admin)
             ->get("/admin/articles?category={$catA->id}")
             ->assertSee('In A')
             ->assertDontSee('In B');
    }

    public function test_index_filters_by_tag(): void
    {
        $admin = User::factory()->admin()->create();
        $tagA = Tag::factory()->create();
        $tagB = Tag::factory()->create();

        $articleA = Article::factory()->create(['title' => 'Tagged with A']);
        $articleA->tags()->attach($tagA->id);

        $articleB = Article::factory()->create(['title' => 'Tagged with B']);
        $articleB->tags()->attach($tagB->id);

        $this->actingAs($admin)
            ->get("/admin/articles?tag={$tagA->id}")
            ->assertSee('Tagged with A')
            ->assertDontSee('Tagged with B');
    }

    public function test_index_filters_combine_tag_with_status(): void
    {
        $admin = User::factory()->admin()->create();
        $tag = Tag::factory()->create();

        $publishedTagged = Article::factory()->published()->create(['title' => 'Published Tagged']);
        $publishedTagged->tags()->attach($tag->id);

        $draftTagged = Article::factory()->create(['title' => 'Draft Tagged', 'status' => 'draft']);
        $draftTagged->tags()->attach($tag->id);

        $this->actingAs($admin)
            ->get("/admin/articles?tag={$tag->id}&status=published")
            ->assertSee('Published Tagged')
            ->assertDontSee('Draft Tagged');
    }

    public function test_index_filters_by_author(): void
    {
        $admin = User::factory()->admin()->create();
        $authorA = User::factory()->create();
        $authorB = User::factory()->create();
        Article::factory()->create(['title' => 'By A', 'user_id' => $authorA->id]);
        Article::factory()->create(['title' => 'By B', 'user_id' => $authorB->id]);

        $this->actingAs($admin)
             ->get("/admin/articles?author={$authorA->id}")
             ->assertSee('By A')
             ->assertDontSee('By B');
    }

    public function test_index_filters_by_search(): void
    {
        $admin = User::factory()->admin()->create();
        Article::factory()->create(['title' => 'Laravel Tips']);
        Article::factory()->create(['title' => 'PHP News']);

        $this->actingAs($admin)
             ->get('/admin/articles?search=Laravel')
             ->assertSee('Laravel Tips')
             ->assertDontSee('PHP News');
    }

    // ═══ DELETE ═══

    public function test_admin_can_delete_any_article(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create();
        $article = Article::factory()->create(['user_id' => $author->id]);

        $this->actingAs($admin)
             ->delete("/admin/articles/{$article->slug}")
             ->assertRedirect('/admin/articles');

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_regular_user_cannot_delete_via_admin_route(): void
    {
        $user = User::factory()->create();
        $article = Article::factory()->create();

        $this->actingAs($user)
             ->delete("/admin/articles/{$article->slug}")
             ->assertForbidden();

        $this->assertDatabaseHas('articles', ['id' => $article->id]);
    }

    public function test_deleting_article_cascades_to_media(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $article = Article::factory()->create();

        $media = Media::create([
            'article_id'    => null,
            'position'      => 0,
            'type'          => 'image',
            'disk'          => 'public',
            'path'          => 'media/uploads/1/test.jpg',
            'original_name' => 'test.jpg',
            'mime_type'     => 'image/jpeg',
            'size'          => 100,
        ]);

        $article->update(['content' => "Test [[media:{$media->id}]] more"]);

        Storage::disk('public')->put('media/uploads/1/test.jpg', 'fake');

        $this->actingAs($admin)
             ->delete("/admin/articles/{$article->slug}");

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
       Storage::disk('public')->assertMissing('media/uploads/1/test.jpg');
    }

    // ═══ FLASH ═══

    public function test_delete_shows_flash_message(): void
    {
        $admin = User::factory()->admin()->create();
        $article = Article::factory()->create();

        $this->actingAs($admin)
             ->delete("/admin/articles/{$article->slug}")
             ->assertSessionHas('status', __('admin.article_deleted'));
    }

    // ═══════════════════════════════════════════════════════
    // BULK ACTIONS
    // ═══════════════════════════════════════════════════════

    public function test_bulk_publish_updates_multiple_articles(): void
    {
        $admin = User::factory()->admin()->create();
        $articles = Article::factory()->count(3)->create(['status' => 'draft']);

        $this->actingAs($admin)->post('/admin/articles/bulk', [
            'ids'    => $articles->pluck('id')->toArray(),
            'action' => 'publish',
        ])->assertRedirect('/admin/articles');

        $this->assertEquals(3, Article::where('status', 'published')->count());
    }

    public function test_bulk_delete_removes_articles(): void
    {
        $admin = User::factory()->admin()->create();
        $articles = Article::factory()->count(3)->create();

        $this->actingAs($admin)->post('/admin/articles/bulk', [
            'ids'    => $articles->pluck('id')->toArray(),
            'action' => 'delete',
        ]);

        $this->assertEquals(0, Article::count());
    }

    public function test_bulk_delete_cascades_media(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        Storage::disk('public')->put('media/test.jpg', 'fake');

        $media = Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'media/test.jpg', 'original_name' => 'test.jpg',
            'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $article = Article::factory()->create([
            'content' => "Content [[media:{$media->id}]] more",
        ]);

        $this->actingAs($admin)->post('/admin/articles/bulk', [
            'ids'    => [$article->id],
            'action' => 'delete',
        ]);

        Storage::disk('public')->assertMissing('media/test.jpg');
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    public function test_bulk_requires_at_least_one_id(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/articles/bulk', [
            'ids'    => [],
            'action' => 'publish',
        ])->assertSessionHasErrors('ids');
    }

    public function test_bulk_rejects_invalid_action(): void
    {
        $admin = User::factory()->admin()->create();
        $article = Article::factory()->create();

        $this->actingAs($admin)->post('/admin/articles/bulk', [
            'ids'    => [$article->id],
            'action' => 'hack',
        ])->assertSessionHasErrors('action');
    }

    public function test_bulk_rejects_nonexistent_ids(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/articles/bulk', [
            'ids'    => [99999],
            'action' => 'delete',
        ])->assertSessionHasErrors('ids.0');
    }

    public function test_regular_user_cannot_bulk_articles(): void
    {
        $user = User::factory()->create();
        $articles = Article::factory()->count(2)->create();

        $this->actingAs($user)->post('/admin/articles/bulk', [
            'ids'    => $articles->pluck('id')->toArray(),
            'action' => 'delete',
        ])->assertForbidden();
    }

    public function test_guest_cannot_bulk_articles(): void
    {
        $articles = Article::factory()->count(2)->create();

        $this->post('/admin/articles/bulk', [
            'ids'    => $articles->pluck('id')->toArray(),
            'action' => 'delete',
        ])->assertRedirect('/login');
    }

    public function test_bulk_flash_message_includes_count(): void
    {
        $admin = User::factory()->admin()->create();
        $articles = Article::factory()->count(2)->create(['status' => 'draft']);

        $this->actingAs($admin)->post('/admin/articles/bulk', [
            'ids'    => $articles->pluck('id')->toArray(),
            'action' => 'publish',
        ])->assertSessionHas('status', __('admin.bulk_published', ['count' => 2]));
    }
}
