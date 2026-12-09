<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_categories(): void
    {
        // 403 forbidden =>  the web server understood your request, but refuses to allow access to the requested page or resource
        $this->get('/admin/categories')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_categories(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/categories')->assertForbidden();
    }

    public function test_admin_can_view_categories_index(): void
    {
        $admin = User::factory()->admin()->create();
        Category::factory()->count(3)->create();

        $this->actingAs($admin)
             ->get('/admin/categories')
             ->assertOk()
             ->assertViewIs('admin.categories.index');
    }

    public function test_admin_can_create_category(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/categories', [
            'name'        => 'Technology',
            'description' => 'All tech news',
        ])->assertRedirect('/admin/categories');

        $this->assertDatabaseHas('categories', [
            'name' => 'Technology',
            'slug' => 'technology',
        ]);
    }

    public function test_duplicate_name_generates_unique_slug(): void
    {
        $admin = User::factory()->admin()->create();
        Category::factory()->create(['name' => 'Tech', 'slug' => 'tech']);

        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Tech']);

        $this->assertDatabaseHas('categories', ['slug' => 'tech-2']);
    }

    public function test_admin_can_update_category(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Old', 'slug' => 'old']);

        $this->actingAs($admin)->patch("/admin/categories/{$category->id}", [
            'name' => 'New Name',
        ]);

        $category->refresh();
        $this->assertEquals('New Name', $category->name);
        $this->assertEquals('new-name', $category->slug);
    }

    public function test_unchanged_name_keeps_slug(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Tech', 'slug' => 'tech']);

        $this->actingAs($admin)->patch("/admin/categories/{$category->id}", [
            'name' => 'Tech',
        ]);

        $this->assertEquals('tech', $category->fresh()->slug);
    }

    public function test_admin_can_delete_category(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $this->actingAs($admin)
             ->delete("/admin/categories/{$category->id}")
             ->assertRedirect('/admin/categories');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_requires_name(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
             ->post('/admin/categories', [])
             ->assertSessionHasErrors('name');
    }

    // don't forget to update it with a new test when implement the articles

    
    // test_deleting_category_nulls_article_fk
}
