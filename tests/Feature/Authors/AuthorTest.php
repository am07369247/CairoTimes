<?php

namespace Tests\Feature\Author;

use App\Models\Article;
use App\Models\Follow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_authors_index(): void
    {
        // assertViewIs() is a Laravel test response assertion that checks which Blade view template
        $this->get('/authors')->assertOk()->assertViewIs('authors.index');
    }

    public function test_index_lists_authors_with_published_articles(): void
    {
        $author = User::factory()->create(['firstname' => 'Visible']);
        Article::factory()->published()->create(['user_id' => $author->id]);

        $noArticles = User::factory()->create(['firstname' => 'NoArticles']);

        $this->get('/authors')
             ->assertSee('Visible')
             ->assertDontSee('NoArticles');
    }

    public function test_index_only_counts_published_articles(): void
    {
        $author = User::factory()->create();
        Article::factory()->published()->create(['user_id' => $author->id]);
        Article::factory()->create(['user_id' => $author->id, 'status' => 'draft']);

        $this->get('/authors')
             ->assertViewHas('authors', function ($authors) {
                 return $authors->first()->articles_count === 1;
             });
    }

    public function test_index_shows_only_authors_not_users_without_articles(): void
    {
        User::factory()->create(['firstname' => 'JustAUser']); // no articles

        $response = $this->get('/authors');
        $response->assertDontSee('JustAUser');
    }

    public function test_guest_can_view_author_profile(): void
    {
        $author = User::factory()->create([
            'firstname' => 'Ali',
            'lastname'  => 'Hassan',
            'username'  => 'alihassan',
        ]);
        Article::factory()->published()->create(['user_id' => $author->id]);

        $this->get("/authors/{$author->username}")
             ->assertOk()
             ->assertViewIs('authors.show')
             ->assertSee('Ali')
             ->assertSee('Hassan')
             ->assertSee('alihassan');
    }

    public function test_author_profile_shows_stats(): void
    {
        $author = User::factory()->create();
        Article::factory()->published()->count(3)->create(['user_id' => $author->id]);
        Follow::factory()->count(5)->create(['following_id' => $author->id]);

        $this->get("/authors/{$author->username}")
             ->assertViewHas('author', function ($a) {
                 return $a->articles_count === 3
                     && $a->followers_count === 5;
             });
    }

    public function test_guest_can_view_author_articles(): void
    {
        $author = User::factory()->create(['username' => 'alihassan']);
        Article::factory()->published()->create([
            'user_id' => $author->id,
            'title'   => 'My Published Article',
        ]);
        Article::factory()->create([
            'user_id' => $author->id,
            'title'   => 'My Draft',
            'status'  => 'draft',
        ]);

        $this->get("/authors/{$author->username}/articles")
             ->assertOk()
             ->assertViewIs('authors.articles')
             ->assertSee('My Published Article')
             ->assertDontSee('My Draft');
    }

    public function test_author_articles_shows_only_that_authors_articles(): void
    {
        $authorA = User::factory()->create(['username' => 'authorA']);
        $authorB = User::factory()->create(['username' => 'authorB']);

        Article::factory()->published()->create([
            'user_id' => $authorA->id,
            'title'   => 'Article by A',
        ]);
        Article::factory()->published()->create([
            'user_id' => $authorB->id,
            'title'   => 'Article by B',
        ]);

        $this->get("/authors/authorA/articles")
             ->assertSee('Article by A')
             ->assertDontSee('Article by B');
    }

    public function test_unknown_username_returns_404(): void
    {
        $this->get('/authors/nonexistent')->assertNotFound();
        $this->get('/authors/nonexistent/articles')->assertNotFound();
    }
}
