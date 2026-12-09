<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    // RefreshDatabase handles database cleanup automatically. You don't need to write deletion code for every test.
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_view_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
             ->get('/admin')
             ->assertOk()
             ->assertViewIs('admin.dashboard');
    }

    // this runs correctly but creating articles creates new users & categories!
    public function test_dashboard_shows_accurate_counts(): void
    {


        $admin = User::factory()->admin()->create();
        User::factory()->count(4)->create();
        $categories = Category::factory()->count(2)->create();
        Tag::factory()->count(3)->create();
        Article::factory()->published()->count(2)->create([
            'user_id' => $admin->id,
            'category_id' => $categories->first()->id,
        ]);
        Article::factory()->count(3)->create([
            'user_id' => $admin->id,
            'category_id' => $categories->first()->id,
            'status' => 'draft',
        ]);

        $this->actingAs($admin)
             ->get('/admin')
             ->assertOk()
             // Check that the page has a variable called stats.
             // then get that stuff inserted is correct in dashboard.
             ->assertViewHas('stats', function ($stats) {
                 return $stats['users']      === 5
                     && $stats['articles']   === 5
                     && $stats['published']  === 2
                     && $stats['drafts']     === 3
                     && $stats['categories'] === 2
                     && $stats['tags']       === 3;
             });

    }

    public function test_dashboard_shows_latest_articles_and_users(): void
    {
        $admin = User::factory()->admin()->create();
        $newest = Article::factory()->create(['title' => 'Newest Article']);
        $newestUser = User::factory()->create(['firstname' => 'Newest']);

        $this->actingAs($admin)
             ->get('/admin')
             ->assertSee('Newest Article')
             ->assertSee('Newest');
    }
}
