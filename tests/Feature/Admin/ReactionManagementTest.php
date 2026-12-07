<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Reaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReactionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_reactions(): void
    {
        $this->get('/admin/reactions')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_reactions(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/reactions')->assertForbidden();
    }

    public function test_admin_can_view_reactions_index(): void
    {
        $admin = User::factory()->admin()->create();
        Reaction::factory()->count(3)->create();

        $this->actingAs($admin)
             ->get('/admin/reactions')
             ->assertOk()
             ->assertViewIs('admin.reactions.index');
    }

    public function test_stats_count_by_type(): void
    {
        $admin = User::factory()->admin()->create();
        $article = Article::factory()->published()->create();
        $users = User::factory()->count(5)->create();

        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[0]->id, 'type' => 'like']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[1]->id, 'type' => 'like']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[2]->id, 'type' => 'love']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[3]->id, 'type' => 'wow']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[4]->id, 'type' => 'like']);

        $this->actingAs($admin)
             ->get('/admin/reactions')
             ->assertViewHas('stats', function ($stats) {
                 return $stats['total'] === 5
                     && $stats['like'] === 3
                     && $stats['love'] === 1
                     && $stats['wow'] === 1
                     && $stats['laugh'] === 0;
             });
    }

    public function test_index_filters_by_type(): void
    {
        $admin = User::factory()->admin()->create();
        Reaction::factory()->create(['type' => 'like']);
        Reaction::factory()->create(['type' => 'love']);

        $this->actingAs($admin)
             ->get('/admin/reactions?type=like')
             ->assertViewHas('reactions', function ($reactions) {
                 return $reactions->total() === 1
                     && $reactions->first()->type->value === 'like';
             });
    }

    public function test_index_filters_by_article(): void
    {
        $admin = User::factory()->admin()->create();
        $articleA = Article::factory()->published()->create(['title' => 'Article A']);
        $articleB = Article::factory()->published()->create(['title' => 'Article B']);

        Reaction::factory()->create(['article_id' => $articleA->id]);
        Reaction::factory()->create(['article_id' => $articleB->id]);

        $this->actingAs($admin)
            ->get("/admin/reactions?article={$articleA->id}")
            ->assertSee(route('articles.show', $articleA))
            ->assertDontSee(route('articles.show', $articleB));
    }

    public function test_index_filters_by_user(): void
    {
        $admin = User::factory()->admin()->create();
        $userA = User::factory()->create(['firstname' => 'Ali']);
        $userB = User::factory()->create(['firstname' => 'Sara']);

        Reaction::factory()->create(['user_id' => $userA->id]);
        Reaction::factory()->create(['user_id' => $userB->id]);

        $this->actingAs($admin)
            ->get("/admin/reactions?user={$userA->id}")
            ->assertSee(route('authors.show', $userA))
            ->assertDontSee(route('authors.show', $userB));
    }
    public function test_articles_dropdown_only_shows_articles_with_reactions(): void
    {
        $admin = User::factory()->admin()->create();
        $withReaction = Article::factory()->published()->create(['title' => 'HasReaction']);
        $withoutReaction = Article::factory()->published()->create(['title' => 'NoReaction']);

        Reaction::factory()->create(['article_id' => $withReaction->id]);

        $this->actingAs($admin)
             ->get('/admin/reactions')
             ->assertSee('HasReaction')
             ->assertDontSee('NoReaction');
    }
}
