<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Bookmark;
use App\Models\BookmarkGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookmarkManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_bookmarks(): void
    {
        $this->get('/admin/bookmarks')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_bookmarks(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/bookmarks')->assertForbidden();
    }

    public function test_admin_can_view_bookmarks_index(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
             ->get('/admin/bookmarks')
             ->assertOk()
             ->assertViewIs('admin.bookmarks.index');
    }

    public function test_stats_are_accurate(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $group = BookmarkGroup::factory()->create(['user_id' => $user->id]);
        $articles = Article::factory()->published()->count(3)->create();

        Bookmark::factory()->create(['user_id' => $user->id, 'article_id' => $articles[0]->id, 'bookmark_group_id' => $group->id]);
        Bookmark::factory()->create(['user_id' => $user->id, 'article_id' => $articles[1]->id, 'bookmark_group_id' => null]);
        Bookmark::factory()->create(['user_id' => $user->id, 'article_id' => $articles[2]->id, 'bookmark_group_id' => null]);

        $this->actingAs($admin)
             ->get('/admin/bookmarks')
             ->assertViewHas('stats', function ($stats) {
                 return $stats['total_bookmarks'] === 3
                     && $stats['total_groups'] === 1
                     && $stats['uncategorized'] === 2
                     && $stats['users_with_bookmarks'] === 1;
             });
    }

    public function test_top_articles_sorted_by_bookmark_count(): void
    {
        $admin = User::factory()->admin()->create();
        $users = User::factory()->count(5)->create();

        $popular = Article::factory()->published()->create(['title' => 'Popular Article']);
        $less = Article::factory()->published()->create(['title' => 'Less Popular']);

        for ($i = 0; $i < 4; $i++) {
            Bookmark::factory()->create(['article_id' => $popular->id, 'user_id' => $users[$i]->id]);
        }
        Bookmark::factory()->create(['article_id' => $less->id, 'user_id' => $users[4]->id]);

        $this->actingAs($admin)
             ->get('/admin/bookmarks')
             ->assertViewHas('topArticles', function ($articles) {
                 return $articles->first()->title === 'Popular Article'
                     && $articles->first()->bookmarks_count === 4;
             });
    }

    public function test_top_users_sorted_by_bookmark_count(): void
    {
        $admin = User::factory()->admin()->create();
        $articles = Article::factory()->published()->count(10)->create();

        $active = User::factory()->create(['firstname' => 'Active']);
        $less = User::factory()->create(['firstname' => 'Less']);

        for ($i = 0; $i < 5; $i++) {
            Bookmark::factory()->create(['user_id' => $active->id, 'article_id' => $articles[$i]->id]);
        }
        Bookmark::factory()->create(['user_id' => $less->id, 'article_id' => $articles[9]->id]);

        $this->actingAs($admin)
             ->get('/admin/bookmarks')
             ->assertViewHas('topUsers', function ($users) {
                 return $users->first()->firstname === 'Active'
                     && $users->first()->bookmarks_count === 5;
             });
    }

    public function test_empty_state_when_no_bookmarks(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
             ->get('/admin/bookmarks')
             ->assertSee(__('admin.no_bookmarks'));
    }
}
