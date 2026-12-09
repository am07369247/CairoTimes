<?php

namespace Tests\Feature\Article;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_only_published_articles(): void
    {
        Article::factory()->published()->create(['title' => 'Public']);
        Article::factory()->create(['title' => 'Hidden Draft']);

        $this->get('/articles')
             // ->assertOk(); asserts that the HTTP response returned a 200 OK status code.
             ->assertOk()
             ->assertSee('Public')
             ->assertDontSee('Hidden Draft');
    }

    public function test_guests_cannot_view_draft_detail(): void
    {
        $draft = Article::factory()->create(['status' => 'draft']);

        $this->get(route('articles.show', $draft))->assertForbidden();
    }

    public function test_author_can_view_own_draft(): void
    {
        $user = User::factory()->create();
        $draft = Article::factory()->create(['status' => 'draft', 'user_id' => $user->id]);

        $this->actingAs($user)
             ->get(route('articles.show', $draft))
             ->assertOk();
    }

    public function test_unverified_user_cannot_create_article(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
             ->get('/articles/create')
             ->assertForbidden();
    }

    public function test_verified_user_can_create_article(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        $response = $this->actingAs($user)->post('/articles', [
            'title'       => 'My First Article',
            'category_id' => $category->id,
            // $tags->pluck('id')->toArray(): Extracts just the IDs from the 2 tag models as a plain array (e.g. [1, 2])
            'tags'        => $tags->pluck('id')->toArray(),
            'content'     => str_repeat('This is my article content. ', 5),
            'status'      => 'published',
        ]);

        $article = Article::where('title', 'My First Article')->first();

        $response->assertRedirect(route('articles.show', $article));
        $this->assertDatabaseHas('articles', [
            'user_id' => $user->id,
            'slug'    => 'my-first-article',
            'status'  => 'published',
        ]);
        $this->assertCount(2, $article->tags);
    }

    public function test_slug_is_unique_when_title_repeats(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        Article::factory()->create(['slug' => 'breaking-news']);

        $this->actingAs($user)->post('/articles', [
            'title'   => 'Breaking News',
            'content' => str_repeat('Some content here. ', 5),
            'status'  => 'published',
        ]);

        $this->assertDatabaseHas('articles', ['slug' => 'breaking-news-2']);
    }

    public function test_only_author_can_edit(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();
        $article = Article::factory()->create(['user_id' => $author->id]);

        $this->actingAs($other)
             ->get(route('articles.edit', $article))
             ->assertForbidden();
    }

    public function test_admin_can_edit_any_article(): void
    {
        $admin = User::factory()->admin()->create();
        $article = Article::factory()->create();

        $this->actingAs($admin)
             ->get(route('articles.edit', $article))
             ->assertOk();
    }

    public function test_author_can_update_article(): void
    {
        $user = User::factory()->create();
        $article = Article::factory()->create([
            'user_id' => $user->id,
            'title'   => 'Old Title',
            'status'  => 'draft',
        ]);

        $this->actingAs($user)->patch(route('articles.update', $article), [
            'title'   => 'New Title',
            'content' => str_repeat('Updated content here. ', 5),
            'status'  => 'published',
        ]);

        $article->refresh();
        $this->assertEquals('New Title', $article->title);
        $this->assertEquals('published', $article->status);
        $this->assertEquals('new-title', $article->slug);
    }

    public function test_unchanged_title_keeps_slug(): void
    {
        $user = User::factory()->create();
        $article = Article::factory()->create([
            'user_id' => $user->id,
            'title'   => 'Fixed Title',
            'slug'    => 'fixed-title',
        ]);

        $this->actingAs($user)->patch(route('articles.update', $article), [
            'title'   => 'Fixed Title',
            'content' => str_repeat('Updated content. ', 5),
            'status'  => 'published',
        ]);

        $this->assertEquals('fixed-title', $article->fresh()->slug);
    }

    public function test_only_author_can_delete(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();
        $article = Article::factory()->create(['user_id' => $author->id]);

        $this->actingAs($other)
             ->delete(route('articles.destroy', $article))
             ->assertForbidden();

        $this->assertDatabaseHas('articles', ['id' => $article->id]);
    }

    public function test_author_can_delete(): void
    {
        $user = User::factory()->create();
        $article = Article::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
             ->delete(route('articles.destroy', $article))
             ->assertRedirect(route('articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_xss_content_is_escaped(): void
    {
        $article = Article::factory()->published()->create([
            'content' => '<script>alert("xss")</script>Safe content here.',
        ]);

        $response = $this->get(route('articles.show', $article));

        // The raw script tag is never emitted, so it cannot execute.
        $response->assertDontSee('<script>alert("xss")</script>', false);

        // The content is HTML-escaped and the safe text remains visible.
        $response->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;Safe content here.', false);
    }
    public function test_index_filters_by_category(): void
    {
        $catA = Category::factory()->create();
        $catB = Category::factory()->create();
        Article::factory()->published()->create(['title' => 'In A', 'category_id' => $catA->id]);
        Article::factory()->published()->create(['title' => 'In B', 'category_id' => $catB->id]);

        $this->get("/articles?category={$catA->id}")
             ->assertSee('In A')
             ->assertDontSee('In B');
    }

    public function test_index_filters_by_tag_slug(): void
    {
        $tag = Tag::factory()->create(['slug' => 'politics']);
        $article = Article::factory()->published()->create(['title' => 'Tagged Article']);
        $article->tags()->attach($tag->id);
        Article::factory()->published()->create(['title' => 'Untagged']);

        $this->get('/articles?tag=politics')
             ->assertSee('Tagged Article')
             ->assertDontSee('Untagged');
    }
}
