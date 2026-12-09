<?php

namespace Tests\Feature\Feed;

use App\Models\Article;
use App\Models\Follow;
use App\Models\Reaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedTest extends TestCase
{
    use RefreshDatabase;


    public function test_guest_redirected_from_both_feeds(): void
    {
        $this->get('/feed')->assertRedirect('/login');
        $this->get('/feed/following')->assertRedirect('/login');
    }

    public function test_unverified_user_cannot_access_feeds(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/feed')->assertForbidden();
        $this->actingAs($user)->get('/feed/following')->assertForbidden();
    }


    public function test_for_you_shows_latest_articles(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        Article::factory()->published()->create(['title' => 'Latest Article']);

        $this->actingAs($user)
             ->get('/feed')
             ->assertOk()
             ->assertSee('Latest Article');
    }

    public function test_for_you_provides_who_to_follow_data(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $popular = User::factory()->create(['firstname' => 'Popular']);
        Follow::factory()->count(3)->create(['following_id' => $popular->id]);

        $this->actingAs($user)
             ->get('/feed')
             ->assertViewHas('topUsers', fn ($users) => $users->contains($popular));
    }

    public function test_for_you_provides_top_articles_data(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $hot = Article::factory()->published()->create(['title' => 'Hot Article']);
        Reaction::factory()->count(5)->create(['article_id' => $hot->id]);

        $this->actingAs($user)
             ->get('/feed')
             ->assertViewHas('topArticles', fn ($articles) => $articles->contains($hot));
    }


    public function test_following_shows_only_followed_authors(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $followed = User::factory()->create();
        $stranger = User::factory()->create();

        Follow::factory()->create([
            'follower_id'  => $user->id,
            'following_id' => $followed->id,
        ]);

        Article::factory()->published()->create([
            'title'   => 'From Followed',
            'user_id' => $followed->id,
        ]);
        Article::factory()->published()->create([
            'title'   => 'From Stranger',
            'user_id' => $stranger->id,
        ]);

        $this->actingAs($user)
             ->get('/feed/following')
             ->assertSee('From Followed')
             ->assertDontSee('From Stranger');
    }

    public function test_following_empty_state_when_no_follows(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
             ->get('/feed/following')
             ->assertSee(__('feed.no_follows_yet'));
    }

    public function test_following_paginates(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $followed = User::factory()->create();
        Follow::factory()->create([
            'follower_id'  => $user->id,
            'following_id' => $followed->id,
        ]);
        Article::factory()->published()->count(20)->create(['user_id' => $followed->id]);

        $response = $this->actingAs($user)->get('/feed/following');

        $response->assertViewHas('followingArticles', fn ($articles) => $articles->count() === 12);
        $response->assertViewHas('followingArticles', fn ($articles) => $articles->total() === 20);
    }


    public function test_top_users_excludes_already_followed(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $followed = User::factory()->create(['firstname' => 'AlreadyFollowed']);
        $notFollowed = User::factory()->create(['firstname' => 'NotFollowed']);

        Follow::factory()->count(5)->create(['following_id' => $followed->id]);
        Follow::factory()->count(3)->create(['following_id' => $notFollowed->id]);

        Follow::factory()->create([
            'follower_id'  => $user->id,
            'following_id' => $followed->id,
        ]);

        $this->actingAs($user)
             ->get('/feed')
             ->assertViewHas('topUsers', fn ($users) => ! $users->contains($followed)
                 && $users->contains($notFollowed));
    }

    public function test_top_users_excludes_self(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'firstname'         => 'SelfUser',
        ]);
        Follow::factory()->count(5)->create(['following_id' => $user->id]);

        $response = $this->actingAs($user)->get('/feed');

        $response->assertOk();
        $response->assertViewHas(
            'topUsers',
            fn ($users) => ! $users->pluck('id')->contains($user->id)
        );
    }

    public function test_top_user_removed_from_suggestions_after_follow(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $target = User::factory()->create(['firstname' => 'Target']);
        Follow::factory()->count(3)->create(['following_id' => $target->id]);

        // Suggested before follow
        $this->actingAs($user)
             ->get('/feed')
             ->assertViewHas('topUsers', fn ($users) => $users->contains($target));

        // Follow them
        Follow::factory()->create([
            'follower_id'  => $user->id,
            'following_id' => $target->id,
        ]);

        // Gone from suggestions
        $this->actingAs($user)
             ->get('/feed')
             ->assertViewHas('topUsers', fn ($users) => ! $users->contains($target));
    }
}
