<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaLibraryTest extends TestCase
{
    use RefreshDatabase;

    // ═══════════════════════════════════════════════════════
    // AUTH
    // ═══════════════════════════════════════════════════════

    public function test_guest_cannot_access_media_library(): void
    {
        $this->get('/admin/media')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_media_library(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/media')->assertForbidden();
    }

    public function test_admin_can_view_media_library(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
             ->get('/admin/media')
             ->assertOk()
             ->assertViewIs('admin.media.index');
    }

    // ═══════════════════════════════════════════════════════
    // STATS
    // ═══════════════════════════════════════════════════════

    public function test_stats_are_accurate(): void
    {
        $admin = User::factory()->admin()->create();

        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'a.jpg', 'original_name' => 'a.jpg', 'mime_type' => 'image/jpeg', 'size' => 1000,
        ]);
        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'b.jpg', 'original_name' => 'b.jpg', 'mime_type' => 'image/jpeg', 'size' => 2000,
        ]);
        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'video', 'disk' => 'public',
            'path' => 'c.mp4', 'original_name' => 'c.mp4', 'mime_type' => 'video/mp4', 'size' => 5000,
        ]);
        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'audio', 'disk' => 'public',
            'path' => 'd.mp3', 'original_name' => 'd.mp3', 'mime_type' => 'audio/mpeg', 'size' => 3000,
        ]);

        $this->actingAs($admin)
             ->get('/admin/media')
             ->assertViewHas('stats', function ($stats) {
                 return $stats['total'] === 4
                     && $stats['images'] === 2
                     && $stats['videos'] === 1
                     && $stats['audio'] === 1
                     && $stats['total_size'] === 11000;
             });
    }

    // ═══════════════════════════════════════════════════════
    // FILTER — TYPE
    // ═══════════════════════════════════════════════════════

    public function test_index_filters_by_type(): void
    {
        $admin = User::factory()->admin()->create();

        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'photo.jpg', 'original_name' => 'photo.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);
        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'video', 'disk' => 'public',
            'path' => 'video.mp4', 'original_name' => 'video.mp4', 'mime_type' => 'video/mp4', 'size' => 100,
        ]);

        $this->actingAs($admin)
             ->get('/admin/media?type=image')
             ->assertSee('photo.jpg')
             ->assertDontSee('video.mp4');
    }

    // ═══════════════════════════════════════════════════════
    // FILTER — USER
    // ═══════════════════════════════════════════════════════

    public function test_index_filters_by_user(): void
    {
        $admin = User::factory()->admin()->create();
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $articleA = Article::factory()->published()->create([
            'user_id' => $userA->id,
            'content' => 'Content A',
        ]);
        $articleB = Article::factory()->published()->create([
            'user_id' => $userB->id,
            'content' => 'Content B',
        ]);

        Media::create([
            'article_id' => $articleA->id, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'a.jpg', 'original_name' => 'a.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);
        Media::create([
            'article_id' => $articleB->id, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'b.jpg', 'original_name' => 'b.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $this->actingAs($admin)
             ->get("/admin/media?user={$userA->id}")
             ->assertSee('a.jpg')
             ->assertDontSee('b.jpg');
    }

    // ═══════════════════════════════════════════════════════
    // FILTER — ARTICLE
    // ═══════════════════════════════════════════════════════

    public function test_index_filters_by_article(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $article = Article::factory()->published()->create([
            'user_id' => $user->id,
            'content' => 'Article content',
        ]);

        $mediaA = Media::create([
            'article_id' => $article->id, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'a.jpg', 'original_name' => 'a.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);
        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'b.jpg', 'original_name' => 'b.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $article->update([
            'content' => "Content with [[media:{$mediaA->id}]] marker",
        ]);

        $this->actingAs($admin)
             ->get("/admin/media?article={$article->id}")
             ->assertSee('a.jpg')
             ->assertDontSee('b.jpg');
    }

    public function test_article_filter_with_no_markers_returns_empty(): void
    {
        $admin = User::factory()->admin()->create();
        $article = Article::factory()->published()->create(['content' => 'No media markers here']);

        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'test.jpg', 'original_name' => 'test.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $this->actingAs($admin)
             ->get("/admin/media?article={$article->id}")
             ->assertViewHas('media', fn ($media) => $media->total() === 0);
    }

    public function test_article_filter_with_nonexistent_article_returns_empty(): void
    {
        $admin = User::factory()->admin()->create();

        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'test.jpg', 'original_name' => 'test.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $this->actingAs($admin)
             ->get('/admin/media?article=99999')
             ->assertOk()
             ->assertViewHas('media', fn ($media) => $media->total() === 0);
    }

    // ═══════════════════════════════════════════════════════
    // FILTER — SEARCH
    // ═══════════════════════════════════════════════════════

    public function test_index_searches_by_filename(): void
    {
        $admin = User::factory()->admin()->create();

        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'photo-2025.jpg', 'original_name' => 'photo-2025.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);
        Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'banner.png', 'original_name' => 'banner.png', 'mime_type' => 'image/png', 'size' => 100,
        ]);

        $this->actingAs($admin)
             ->get('/admin/media?search=photo')
             ->assertSee('photo-2025.jpg')
             ->assertDontSee('banner.png');
    }

    // ═══════════════════════════════════════════════════════
    // FILTER — COMBINED
    // ═══════════════════════════════════════════════════════

    public function test_filters_combine_correctly(): void
    {
        $admin = User::factory()->admin()->create();
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $articleA = Article::factory()->published()->create(['user_id' => $userA->id]);
        $articleB = Article::factory()->published()->create(['user_id' => $userB->id]);

        Media::create([
            'article_id' => $articleA->id, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'a.jpg', 'original_name' => 'a.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);
        Media::create([
            'article_id' => $articleA->id, 'position' => 0, 'type' => 'video', 'disk' => 'public',
            'path' => 'b.mp4', 'original_name' => 'b.mp4', 'mime_type' => 'video/mp4', 'size' => 100,
        ]);
        Media::create([
            'article_id' => $articleB->id, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'c.jpg', 'original_name' => 'c.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $this->actingAs($admin)
             ->get("/admin/media?user={$userA->id}&type=image")
             ->assertSee('a.jpg')
             ->assertDontSee('b.mp4')
             ->assertDontSee('c.jpg');
    }

    // ═══════════════════════════════════════════════════════
    // PAGINATION — 32 per page
    // ═══════════════════════════════════════════════════════

    public function test_pagination_shows_32_per_page(): void
    {
        $admin = User::factory()->admin()->create();

        for ($i = 0; $i < 40; $i++) {
            Media::create([
                'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
                'path' => "test-{$i}.jpg", 'original_name' => "test-{$i}.jpg",
                'mime_type' => 'image/jpeg', 'size' => 100,
            ]);
        }

        $this->actingAs($admin)
             ->get('/admin/media')
             ->assertViewHas('media', function ($media) {
                 return $media->perPage() === 32
                     && $media->count() === 32
                     && $media->total() === 40;
             });
    }

    public function test_page_two_shows_remaining_items(): void
    {
        $admin = User::factory()->admin()->create();

        for ($i = 0; $i < 40; $i++) {
            Media::create([
                'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
                'path' => "test-{$i}.jpg", 'original_name' => "test-{$i}.jpg",
                'mime_type' => 'image/jpeg', 'size' => 100,
            ]);
        }

        $this->actingAs($admin)
             ->get('/admin/media?page=2')
             ->assertViewHas('media', function ($media) {
                 return $media->count() === 8
                     && $media->currentPage() === 2;
             });
    }

    // ═══════════════════════════════════════════════════════
    // DROPDOWNS — users with media, articles with media
    // ═══════════════════════════════════════════════════════

    public function test_users_dropdown_shows_only_authors(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create(['firstname' => 'Author']);
        $other = User::factory()->create(['firstname' => 'OtherUser']);

        $article = Article::factory()->published()->create(['user_id' => $author->id]);

        Media::create([
            'article_id' => $article->id, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'a.jpg', 'original_name' => 'a.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $this->actingAs($admin)
             ->get('/admin/media')
             ->assertSee('Author')
             ->assertDontSee('OtherUser');
    }

    public function test_articles_dropdown_shows_only_articles_with_media(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $articleWithMedia = Article::factory()->published()->create([
            'user_id' => $user->id,
            'title' => 'HasMediaArticle',
            'content' => 'Content with [[media:1]] marker',
        ]);
        $articleNoMedia = Article::factory()->published()->create([
            'user_id' => $user->id,
            'title' => 'NoMediaArticle',
            'content' => 'Plain text no markers',
        ]);

        $this->actingAs($admin)
             ->get('/admin/media')
             ->assertSee('HasMediaArticle')
             ->assertDontSee('NoMediaArticle');
    }

    // ═══════════════════════════════════════════════════════
    // DELETE
    // ═══════════════════════════════════════════════════════

    public function test_admin_can_delete_media(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        Storage::disk('public')->put('media/test.jpg', 'fake content');

        $media = Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'media/test.jpg', 'original_name' => 'test.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $this->actingAs($admin)
             ->delete("/admin/media/{$media->id}")
             ->assertRedirect('/admin/media');

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing('media/test.jpg');
    }

    public function test_regular_user_cannot_delete_media(): void
    {
        $user = User::factory()->create();

        $media = Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'media/test.jpg', 'original_name' => 'test.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $this->actingAs($user)
             ->delete("/admin/media/{$media->id}")
             ->assertForbidden();

        $this->assertDatabaseHas('media', ['id' => $media->id]);
    }

    public function test_delete_shows_flash_message(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $media = Media::create([
            'article_id' => null, 'position' => 0, 'type' => 'image', 'disk' => 'public',
            'path' => 'media/test.jpg', 'original_name' => 'test.jpg', 'mime_type' => 'image/jpeg', 'size' => 100,
        ]);

        $this->actingAs($admin)
             ->delete("/admin/media/{$media->id}")
             ->assertSessionHas('status', __('admin.media_deleted'));
    }

    // ═══════════════════════════════════════════════════════
    // EMPTY STATE
    // ═══════════════════════════════════════════════════════

    public function test_empty_library_shows_empty_state(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
             ->get('/admin/media')
             ->assertSee(__('admin.media_empty'));
    }
}
