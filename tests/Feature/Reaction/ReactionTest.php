<?php

namespace Tests\Feature\Reaction;

use App\Actions\Reaction\GetArticleReactions;
use App\Enums\ReactionType;
use App\Models\Article;
use App\Models\Reaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_react(): void
    {
        $article = Article::factory()->published()->create();

        $this->post("/articles/{$article->slug}/react", ['type' => 'like'])
             ->assertRedirect('/login');

        $this->assertDatabaseCount('reactions', 0);
    }

    public function test_unverified_user_cannot_react(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $article = Article::factory()->published()->create();

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/react", ['type' => 'like'])
             ->assertForbidden();

        $this->assertDatabaseCount('reactions', 0);
    }

    public function test_verified_user_can_react(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/react", ['type' => 'love'])
             ->assertRedirect();

        $this->assertDatabaseHas('reactions', [
            'user_id'    => $user->id,
            'article_id' => $article->id,
            'type'       => 'love',
        ]);
    }

    public function test_same_type_again_removes_reaction(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();
        Reaction::factory()->create([
            'user_id'    => $user->id,
            'article_id' => $article->id,
            'type'       => 'like',
        ]);

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/react", ['type' => 'like']);

        $this->assertDatabaseCount('reactions', 0);
    }

    public function test_different_type_switches_reaction(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();
        Reaction::factory()->create([
            'user_id'    => $user->id,
            'article_id' => $article->id,
            'type'       => 'like',
        ]);

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/react", ['type' => 'love']);

        $this->assertDatabaseCount('reactions', 1);
        $this->assertDatabaseHas('reactions', [
            'user_id'    => $user->id,
            'article_id' => $article->id,
            'type'       => 'love',
        ]);
    }

    public function test_invalid_type_rejected(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/react", ['type' => 'explode'])
             ->assertSessionHasErrors('type');

        $this->assertDatabaseCount('reactions', 0);
    }

    public function test_one_reaction_per_user_per_article(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();

        $this->actingAs($user)->post("/articles/{$article->slug}/react", ['type' => 'like']);
        $this->actingAs($user)->post("/articles/{$article->slug}/react", ['type' => 'wow']);
        $this->actingAs($user)->post("/articles/{$article->slug}/react", ['type' => 'sad']);

        $this->assertDatabaseCount('reactions', 1);
        $this->assertDatabaseHas('reactions', [
            'user_id'    => $user->id,
            'article_id' => $article->id,
            'type'       => 'sad',
        ]);
    }

    public function test_get_article_reactions_counts_by_type(): void
    {
        $article = Article::factory()->published()->create();
        $users = User::factory()->count(5)->create();

        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[0]->id, 'type' => 'like']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[1]->id, 'type' => 'like']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[2]->id, 'type' => 'love']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[3]->id, 'type' => 'wow']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[4]->id, 'type' => 'like']);

        $counts = (new GetArticleReactions)->execute($article, null)['counts'];

        $this->assertEquals(3, $counts['like']);
        $this->assertEquals(1, $counts['love']);
        $this->assertEquals(1, $counts['wow']);
        $this->assertArrayNotHasKey('sad', $counts);
    }

    public function test_reaction_by_user_returns_current(): void
    {
        $user = User::factory()->create();
        $article = Article::factory()->published()->create();
        Reaction::factory()->create([
            'user_id'    => $user->id,
            'article_id' => $article->id,
            'type'       => 'love',
        ]);

        $result = (new GetArticleReactions)->execute($article, $user);

        $this->assertEquals(ReactionType::Love, $result['userReaction']);
        $this->assertNull(
            (new GetArticleReactions)->execute($article, User::factory()->create())['userReaction']
        );
    }

    public function test_reaction_type_casts_to_enum(): void
    {
        $reaction = Reaction::factory()->create(['type' => 'wow']);

        $this->assertInstanceOf(ReactionType::class, $reaction->fresh()->type);
        $this->assertEquals(ReactionType::Wow, $reaction->fresh()->type);
    }

    public function test_deleting_article_cascades_reactions(): void
    {
        $article = Article::factory()->published()->create();
        Reaction::factory()->count(3)->create(['article_id' => $article->id]);

        $article->delete();

        $this->assertDatabaseCount('reactions', 0);
    }

    public function test_reaction_count_shown_on_article_page(): void
    {
        $article = Article::factory()->published()->create();
        Reaction::factory()->count(3)->create([
            'article_id' => $article->id,
            'type'       => 'like',
        ]);

        $this->get("/articles/{$article->slug}")
             ->assertSee('👍')
             ->assertSee('3');
    }

    public function test_reaction_counts_by_type(): void
    {
        $article = Article::factory()->published()->create();
        $users = User::factory()->count(5)->create();

        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[0]->id, 'type' => 'like']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[1]->id, 'type' => 'like']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[2]->id, 'type' => 'love']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[3]->id, 'type' => 'love']);
        Reaction::factory()->create(['article_id' => $article->id, 'user_id' => $users[4]->id, 'type' => 'angry']);

        $counts = (new GetArticleReactions)->execute($article, null)['counts'];

        $this->assertEquals(['like' => 2, 'love' => 2, 'angry' => 1], $counts);
    }

    public function test_action_reaction_by_user_returns_current(): void
    {
        $user = User::factory()->create();
        $article = Article::factory()->published()->create();
        Reaction::factory()->create([
            'user_id'    => $user->id,
            'article_id' => $article->id,
            'type'       => 'love',
        ]);

        $action = new GetArticleReactions;

        $this->assertEquals(ReactionType::Love, $action->execute($article, $user)['userReaction']);
        $this->assertNull($action->execute($article, User::factory()->create())['userReaction']);
    }
}
