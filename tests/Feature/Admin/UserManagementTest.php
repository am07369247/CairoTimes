<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    // ═══ AUTH ═══

    public function test_guest_cannot_access_users_index(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_users_index(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_view_users_index(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->count(3)->create();

        $this->actingAs($admin)
             ->get('/admin/users')
             ->assertOk()
             ->assertViewIs('admin.users.index');
    }

    // ═══ FILTERS ═══

    public function test_index_filters_by_role(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['firstname' => 'RegularUser', 'role' => 'user']);
        User::factory()->admin()->create(['firstname' => 'OtherAdmin']);

        $this->actingAs($admin)
             ->get('/admin/users?role=admin')
             ->assertSee('OtherAdmin')
             ->assertDontSee('RegularUser');
    }

    public function test_index_filters_by_status(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['firstname' => 'ActiveUser', 'status' => 'active']);
        User::factory()->create(['firstname' => 'SuspendedUser', 'status' => 'suspended']);

        $this->actingAs($admin)
             ->get('/admin/users?status=suspended')
             ->assertSee('SuspendedUser')
             ->assertDontSee('ActiveUser');
    }

    public function test_index_searches_by_name(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['firstname' => 'Ahmed']);
        User::factory()->create(['firstname' => 'Sara']);

        $this->actingAs($admin)
             ->get('/admin/users?search=Ahmed')
             ->assertSee('Ahmed')
             ->assertDontSee('Sara');
    }

    public function test_index_searches_by_email(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['email' => 'target@example.com']);
        User::factory()->create(['email' => 'other@example.com']);

        $this->actingAs($admin)
             ->get('/admin/users?search=target')
             ->assertSee('target@example.com')
             ->assertDontSee('other@example.com');
    }

    public function test_index_filters_combine_search_and_role(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['firstname' => 'Sara', 'role' => 'admin']);
        User::factory()->create(['firstname' => 'Sara', 'role' => 'user']);
        User::factory()->create(['firstname' => 'Ahmed', 'role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/users?search=Sara&role=admin');

        $response->assertOk();
        $response->assertViewHas('users', function ($users) {
            return $users->total() === 1
                && $users->first()->firstname === 'Sara'
                && $users->first()->role === 'admin';
        });
    }

    // ═══ ROLE UPDATE ═══

    public function test_admin_can_promote_user_to_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
             ->patch(route('admin.users.role', $user), ['role' => 'admin'])
             ->assertRedirect();

        $this->assertEquals('admin', $user->fresh()->role);
    }

    public function test_admin_can_demote_another_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();

        $this->actingAs($admin)
             ->patch(route('admin.users.role', $otherAdmin), ['role' => 'user'])
             ->assertRedirect();

        $this->assertEquals('user', $otherAdmin->fresh()->role);
    }

    public function test_admin_cannot_change_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
             ->patch(route('admin.users.role', $admin), ['role' => 'user'])
             ->assertForbidden();

        $this->assertEquals('admin', $admin->fresh()->role);
    }

    public function test_regular_user_cannot_change_roles(): void
    {
        $user = User::factory()->create();
        $target = User::factory()->create();

        $this->actingAs($user)
             ->patch(route('admin.users.role', $target), ['role' => 'admin'])
             ->assertForbidden();

        $this->assertEquals('user', $target->fresh()->role);
    }

    public function test_invalid_role_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
             ->patch(route('admin.users.role', $user), ['role' => 'superadmin'])
             ->assertSessionHasErrors('role');

        $this->assertEquals('user', $user->fresh()->role);
    }

    // ═══ STATUS UPDATE ═══

    public function test_admin_can_suspend_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['status' => 'active']);

        $this->actingAs($admin)
             ->patch(route('admin.users.status', $user), ['status' => 'suspended'])
             ->assertRedirect();

        $this->assertEquals('suspended', $user->fresh()->status);
    }

    public function test_admin_can_reactivate_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['status' => 'suspended']);

        $this->actingAs($admin)
             ->patch(route('admin.users.status', $user), ['status' => 'active'])
             ->assertRedirect();

        $this->assertEquals('active', $user->fresh()->status);
    }

    public function test_admin_cannot_suspend_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
             ->patch(route('admin.users.status', $admin), ['status' => 'suspended'])
             ->assertForbidden();

        $this->assertEquals('active', $admin->fresh()->status);
    }

    public function test_invalid_status_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
             ->patch(route('admin.users.status', $user), ['status' => 'banned'])
             ->assertSessionHasErrors('status');

        $this->assertEquals('active', $user->fresh()->status);
    }

    // ═══ FLASH MESSAGES ═══

    public function test_role_update_shows_flash(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
             ->patch(route('admin.users.role', $user), ['role' => 'admin'])
             ->assertSessionHas('status', __('admin.role_updated'));
    }

    public function test_status_update_shows_flash(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)
             ->patch(route('admin.users.status', $user), ['status' => 'suspended'])
             ->assertSessionHas('status', __('admin.status_updated'));
    }

    // ═══ VIEW LINKS ═══

    public function test_author_profile_link(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['username' => 'testuser']);

        $this->actingAs($admin)
             ->get(route('authors.show', $user))
             ->assertOk();
    }

    public function test_author_articles_link(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['username' => 'testuser']);

        $this->actingAs($admin)
             ->get(route('authors.articles', $user))
             ->assertOk();
    }

    // ═══════════════════════════════════════════════════════
    // BULK ACTIONS
    // ═══════════════════════════════════════════════════════

    public function test_bulk_suspend_updates_multiple_users(): void
    {
        $admin = User::factory()->admin()->create();
        $users = User::factory()->count(3)->create(['status' => 'active']);

        $this->actingAs($admin)->post('/admin/users/bulk', [
            'ids'    => $users->pluck('id')->toArray(),
            'action' => 'suspend',
        ])->assertRedirect('/admin/users');

        $this->assertEquals(3, User::where('status', 'suspended')->count());
    }

    public function test_bulk_activate_updates_multiple_users(): void
    {
        $admin = User::factory()->admin()->create();
        $users = User::factory()->count(2)->create(['status' => 'suspended']);

        $this->actingAs($admin)->post('/admin/users/bulk', [
            'ids'    => $users->pluck('id')->toArray(),
            'action' => 'activate',
        ]);

        $this->assertEquals(3, User::where('status', 'active')->count());
    }

    public function test_bulk_cannot_suspend_self(): void
    {
        $admin = User::factory()->admin()->create();
        $otherUser = User::factory()->create(['status' => 'active']);

        $this->actingAs($admin)->post('/admin/users/bulk', [
            'ids'    => [$admin->id, $otherUser->id],
            'action' => 'suspend',
        ]);

        $this->assertEquals('active', $admin->fresh()->status);
        $this->assertEquals('suspended', $otherUser->fresh()->status);
    }

    public function test_bulk_requires_at_least_one_id(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/users/bulk', [
            'ids'    => [],
            'action' => 'suspend',
        ])->assertSessionHasErrors('ids');
    }

    public function test_bulk_rejects_invalid_action(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)->post('/admin/users/bulk', [
            'ids'    => [$user->id],
            'action' => 'delete',  // not allowed for users
        ])->assertSessionHasErrors('action');
    }

    public function test_regular_user_cannot_bulk_users(): void
    {
        $user = User::factory()->create();
        $targets = User::factory()->count(2)->create();

        $this->actingAs($user)->post('/admin/users/bulk', [
            'ids'    => $targets->pluck('id')->toArray(),
            'action' => 'suspend',
        ])->assertForbidden();
    }

    public function test_bulk_flash_message_includes_count(): void
    {
        $admin = User::factory()->admin()->create();
        $users = User::factory()->count(2)->create(['status' => 'active']);

        $this->actingAs($admin)->post('/admin/users/bulk', [
            'ids'    => $users->pluck('id')->toArray(),
            'action' => 'suspend',
        ])->assertSessionHas('status', __('admin.bulk_suspended', ['count' => 2]));
    }
}
