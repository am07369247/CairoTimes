<?php

namespace Tests\Feature\Media;

use App\Actions\Article\RenderArticleContent;
use App\Models\Article;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaTest extends TestCase
{
    use RefreshDatabase;

    // ── Upload ──────────────────────────────────────────────

    public function test_upload_returns_marker(): void
    {
        Storage::fake('public');
        $user = User::factory()->verified()->create();

        $response = $this->actingAs($user)->postJson('/media/upload', [
            // The file is a fake image for testing purposes.
            'file' => UploadedFile::fake()->image('photo.jpg'),
        ]);

        $response->assertOk()
            ->assertJsonStructure(['id', 'url', 'type', 'marker', 'original_name']);

        $this->assertMatchesRegularExpression('/^\[\[media:\d+\]\]$/', $response->json('marker'));

        $media = Media::findOrFail($response->json('id'));

        $this->assertNull($media->article_id);
        $this->assertStringStartsWith("media/uploads/{$user->id}/", $media->path);
        Storage::disk('public')->assertExists($media->path);
    }

    public function test_unverified_user_cannot_upload(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/media/upload', [
                'file' => UploadedFile::fake()->image('photo.jpg'),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('media', 0);
    }

    public function test_upload_rejects_unsupported_file_types(): void
    {
        Storage::fake('public');
        $user = User::factory()->verified()->create();

        $this->actingAs($user)
            ->postJson('/media/upload', [
                'file' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('file');
    }

    // ── Rendering ───────────────────────────────────────────

    public function test_article_with_markers_renders_all_inline_media_in_order(): void
    {
        Storage::fake('public');
        $user = User::factory()->verified()->create();

        $media1 = $this->createImageMedia($user, 'a.jpg');
        $media2 = $this->createImageMedia($user, 'b.jpg');

        $content = "Intro text\n\n[[media:{$media1->id}]]\n\nMiddle text\n\n[[media:{$media2->id}]]\n\nEnd text";

        $article = Article::factory()->published()->create([
            'user_id' => $user->id,
            'content' => $content,
        ]);

        $rendered = (new RenderArticleContent)->execute($article);

        // It checks whether the rendered HTML contains the correct paths to the uploaded media files.
        $this->assertStringContainsString('media/uploads/'.$user->id.'/a.jpg', $rendered);
        $this->assertStringContainsString('media/uploads/'.$user->id.'/b.jpg', $rendered);

        // Order preserved.
        $this->assertLessThan(
            strpos($rendered, 'b.jpg'),
            strpos($rendered, 'a.jpg')
        );

        // Text between images preserved.
        $this->assertStringContainsString('Middle text', $rendered);

        // Markers gone.
        $this->assertStringNotContainsString('[[media:', $rendered);

        // Images render at natural size, capped to the article width.
        $this->assertStringContainsString('mx-auto block h-auto max-w-full', $rendered);
    }

    public function test_missing_media_removes_marker_silently(): void
    {
        $article = Article::factory()->published()->create([
            'content' => 'Text [[media:99999]] more text',
        ]);

        $rendered = (new RenderArticleContent)->execute($article);

        $this->assertStringNotContainsString('[[media:', $rendered);
        $this->assertStringContainsString('Text', $rendered);
        $this->assertStringContainsString('more text', $rendered);
    }

    public function test_content_is_escaped(): void
    {
        $article = Article::factory()->published()->create([
            'content' => '<script>alert(1)</script>Safe text',
        ]);

        $rendered = (new RenderArticleContent)->execute($article);

        $this->assertStringNotContainsString('<script>', $rendered);
        $this->assertStringContainsString('&lt;script&gt;', $rendered);
    }

    public function test_article_page_renders_media_markers(): void
    {
        Storage::fake('public');
        $user = User::factory()->verified()->create();
        $media = $this->createImageMedia($user, 'photo.jpg');

        $article = Article::factory()->published()->create([
            'user_id' => $user->id,
            'content' => 'Intro [[media:'.$media->id.']] '.str_repeat('text ', 10),
        ]);

        $response = $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('media/uploads/'.$user->id.'/photo.jpg', false);

        // Only the rendered body must be marker-free; the meta description still contains the raw article content.
        // viewData() gets the renderedContent variable passed from the controller to the Blade view.
        $this->assertStringNotContainsString('[[media:', $response->viewData('renderedContent'));
    }

    // ── Attaching / syncing media ───────────────────────────

    public function test_creating_article_attaches_media_referenced_by_markers(): void
    {
        Storage::fake('public');
        $user = User::factory()->verified()->create();

        $upload = $this->actingAs($user)->postJson('/media/upload', [
            'file' => UploadedFile::fake()->image('photo.jpg'),
        ])->assertOk();

        $mediaId = $upload->json('id');
        $content = 'Intro text [[media:'.$mediaId.']] '.str_repeat('More content. ', 5);

        $response = $this->actingAs($user)->post('/articles', [
            'title'   => 'Article With Media',
            'content' => $content,
            'status'  => 'published',
        ]);

        $article = Article::where('title', 'Article With Media')->firstOrFail();

        $response->assertRedirect(route('articles.show', $article));
        $this->assertDatabaseHas('media', [
            'id'         => $mediaId,
            'article_id' => $article->id,
        ]);
    }

    public function test_updating_article_keeps_referenced_media_and_deletes_removed_media(): void
    {
        Storage::fake('public');
        $user = User::factory()->verified()->create();

        $kept = $this->createImageMedia($user, 'keep.jpg');
        $removed = $this->createImageMedia($user, 'remove.jpg');

        $oldContent = 'Old content [[media:'.$kept->id.']] and [[media:'.$removed->id.']] '.str_repeat('filler ', 10);

        $article = Article::factory()->create([
            'user_id' => $user->id,
            'title'   => 'Media Sync Article',
            'content' => $oldContent,
            'status'  => 'published',
        ]);

        $newContent = 'New content [[media:'.$kept->id.']] '.str_repeat('filler ', 10);

        $this->actingAs($user)
            ->put(route('articles.update', $article), [
                'title'   => $article->title,
                'content' => $newContent,
                'status'  => 'published',
            ])
            ->assertRedirect(route('articles.show', $article));

        // Kept media is attached to the article.
        $this->assertDatabaseHas('media', [
            'id'         => $kept->id,
            'article_id' => $article->id,
        ]);
        Storage::disk('public')->assertExists($kept->path);

        // Removed media row and file are gone.
        $this->assertDatabaseMissing('media', ['id' => $removed->id]);
        Storage::disk('public')->assertMissing($removed->path);
    }

    // ── Deleting media directly ─────────────────────────────

    public function test_owner_can_delete_media_directly(): void
    {
        Storage::fake('public');
        $user = User::factory()->verified()->create();
        $media = $this->createImageMedia($user, 'photo.jpg');

        $this->actingAs($user)
            // Sends a DELETE request to that URL and expects JSON as the response format.
            /*
                DELETE /media/5
                Accept: application/json
            */
            ->deleteJson(route('media.destroy', $media))
            ->assertOk()
            ->assertJson(['deleted' => true]);

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->path);
    }

    public function test_non_owner_cannot_delete_media(): void
    {
        Storage::fake('public');
        $owner = User::factory()->verified()->create();
        $other = User::factory()->verified()->create();
        $media = $this->createImageMedia($owner, 'photo.jpg');

        $this->actingAs($other)
            ->deleteJson(route('media.destroy', $media))
            ->assertForbidden();

        $this->assertDatabaseHas('media', ['id' => $media->id]);
        Storage::disk('public')->assertExists($media->path);
    }

    // ── Deleting articles ───────────────────────────────────

    public function test_deleting_article_removes_marked_media(): void
    {
        Storage::fake('public');
        $user = User::factory()->verified()->create();
        $media = $this->createImageMedia($user, 'photo.jpg');

        $article = Article::factory()->published()->create([
            'user_id' => $user->id,
            'content' => 'Text [[media:'.$media->id.']] more',
        ]);

        $this->actingAs($user)
            ->delete(route('articles.destroy', $article))
            ->assertRedirect(route('articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->path);
    }

    // ── Edit page ───────────────────────────────────────────

    public function test_edit_page_loads_media_from_content_markers(): void
    {
        Storage::fake('public');
        $user = User::factory()->verified()->create();
        $media = $this->createImageMedia($user, 'photo.jpg');

        $article = Article::factory()->create([
            'user_id' => $user->id,
            'content' => 'Text [[media:'.$media->id.']] more',
        ]);

        $this->actingAs($user)
            ->get(route('articles.edit', $article))
            ->assertOk()
            // $articleMedia: the media collection passed by the controller.
            ->assertViewHas('articleMedia', fn ($articleMedia) => $articleMedia->contains('id', $media->id))
            // Check that the filename appears on the page
            ->assertSee($media->original_name);
    }

    private function createImageMedia(User $user, string $name): Media
    {
        $path = "media/uploads/{$user->id}/{$name}";

        Storage::disk('public')->put($path, 'fake');

        return Media::create([
            'article_id'    => null,
            'position'      => 0,
            'type'          => 'image',
            'disk'          => 'public',
            'path'          => $path,
            'original_name' => $name,
            'mime_type'     => 'image/jpeg',
            'size'          => 100,
        ]);
    }
}
