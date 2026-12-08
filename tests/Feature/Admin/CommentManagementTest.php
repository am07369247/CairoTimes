<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentManagementTest extends TestCase
{
    use RefreshDatabase;

    // ═══ AUTH ═══

    public function test_guest_cannot_access_comments_index(): void
    {
        $this->get('/admin/comments')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_comments_index(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/comments')->assertForbidden();
    }

    public function test_admin_can_view_comments_index(): void
    {
        $admin = User::factory()->admin()->create();
        Comment::factory()->count(3)->create();

        $this->actingAs($admin)
             ->get('/admin/comments')
             ->assertOk()
             ->assertViewIs('admin.comments.index');
    }

    // ═══ INDEX ═══

    public function test_index_lists_all_comments(): void
    {
        $admin = User::factory()->admin()->create();
        Comment::factory()->create(['content' => 'First comment']);
        Comment::factory()->create(['content' => 'Second comment']);

        $this->actingAs($admin)
             ->get('/admin/comments')
             ->assertSee('First comment')
             ->assertSee('Second comment');
    }

    public function test_index_filters_by_article(): void
    {
        $admin = User::factory()->admin()->create();
        $articleA = Article::factory()->published()->create();
        $articleB = Article::factory()->published()->create();

        Comment::factory()->create(['content' => 'On article A', 'article_id' => $articleA->id]);
        Comment::factory()->create(['content' => 'On article B', 'article_id' => $articleB->id]);

        $this->actingAs($admin)
             ->get("/admin/comments?article={$articleA->id}")
             ->assertSee('On article A')
             ->assertDontSee('On article B');
    }

    public function test_index_filters_by_search(): void
    {
        $admin = User::factory()->admin()->create();
        Comment::factory()->create(['content' => 'This is great content']);
        Comment::factory()->create(['content' => 'This is bad']);

        $this->actingAs($admin)
             ->get('/admin/comments?search=great')
             ->assertSee('This is great content')
             ->assertDontSee('This is bad');
    }

    public function test_index_filters_by_top_level(): void
    {
        $admin = User::factory()->admin()->create();
        $article = Article::factory()->published()->create();

        $topLevel = Comment::factory()->create([
            'content' => 'Top level comment',
            'article_id' => $article->id,
            'parent_id' => null,
        ]);

        $reply = Comment::factory()->create([
            'content' => 'Nested reply',
            'article_id' => $article->id,
            'parent_id' => $topLevel->id,
        ]);

        $this->actingAs($admin)
             ->get('/admin/comments?top_level=1')
             ->assertSee('Top level comment')
             ->assertDontSee('Nested reply');
    }

    public function test_index_combines_article_and_search_filters(): void
    {
        $admin = User::factory()->admin()->create();
        $articleA = Article::factory()->published()->create();
        $articleB = Article::factory()->published()->create();

        Comment::factory()->create(['content' => 'Great post', 'article_id' => $articleA->id]);
        Comment::factory()->create(['content' => 'Great take', 'article_id' => $articleB->id]);
        Comment::factory()->create(['content' => 'Bad post', 'article_id' => $articleA->id]);

        $this->actingAs($admin)
             ->get("/admin/comments?article={$articleA->id}&search=great")
             ->assertSee('Great post')
             ->assertDontSee('Great take')
             ->assertDontSee('Bad post');
    }

    // ═══ DELETE ═══

    public function test_admin_can_delete_any_comment(): void
    {
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($admin)
             ->delete("/admin/comments/{$comment->id}")
             ->assertRedirect('/admin/comments');

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_regular_user_cannot_delete_via_admin_route(): void
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($user)
             ->delete("/admin/comments/{$comment->id}")
             ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function test_deleting_parent_cascades_to_replies(): void
    {
        $admin = User::factory()->admin()->create();
        $parent = Comment::factory()->create();
        $reply1 = Comment::factory()->create(['parent_id' => $parent->id]);
        $reply2 = Comment::factory()->create(['parent_id' => $parent->id]);

        $this->actingAs($admin)
             ->delete("/admin/comments/{$parent->id}");

        $this->assertDatabaseMissing('comments', ['id' => $parent->id]);
        $this->assertDatabaseMissing('comments', ['id' => $reply1->id]);
        $this->assertDatabaseMissing('comments', ['id' => $reply2->id]);
    }

    public function test_deleting_reply_does_not_delete_parent(): void
    {
        $admin = User::factory()->admin()->create();
        $parent = Comment::factory()->create();
        $reply = Comment::factory()->create(['parent_id' => $parent->id]);

        $this->actingAs($admin)
             ->delete("/admin/comments/{$reply->id}");

        $this->assertDatabaseMissing('comments', ['id' => $reply->id]);
        $this->assertDatabaseHas('comments', ['id' => $parent->id]);
    }

    // ═══ FLASH ═══

    public function test_delete_shows_flash_message(): void
    {
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($admin)
             ->delete("/admin/comments/{$comment->id}")
             ->assertSessionHas('status', __('admin.comment_deleted'));
    }


    // ═══════════════════════════════════════════════════════
    // BULK ACTIONS
    // ═══════════════════════════════════════════════════════

    public function test_bulk_delete_removes_multiple_comments(): void
    {
        $admin = User::factory()->admin()->create();
        $comments = Comment::factory()->count(3)->create();

        $this->actingAs($admin)->post('/admin/comments/bulk', [
            'ids'    => $comments->pluck('id')->toArray(),
            'action' => 'delete',
        ])->assertRedirect('/admin/comments');

        $this->assertEquals(0, Comment::count());
    }

    public function test_bulk_delete_cascades_replies(): void
    {
        $admin = User::factory()->admin()->create();
        $parent = Comment::factory()->create();
        $reply1 = Comment::factory()->create(['parent_id' => $parent->id]);
        $reply2 = Comment::factory()->create(['parent_id' => $parent->id]);

        $this->actingAs($admin)->post('/admin/comments/bulk', [
            'ids'    => [$parent->id],
            'action' => 'delete',
        ]);

        $this->assertEquals(0, Comment::count());
    }

    public function test_bulk_only_deletes_selected_comments(): void
    {
        $admin = User::factory()->admin()->create();
        $toDelete = Comment::factory()->count(2)->create();
        $toKeep = Comment::factory()->count(2)->create();

        $this->actingAs($admin)->post('/admin/comments/bulk', [
            'ids'    => $toDelete->pluck('id')->toArray(),
            'action' => 'delete',
        ]);

        $this->assertEquals(2, Comment::count());
        $this->assertDatabaseMissing('comments', ['id' => $toDelete[0]->id]);
        $this->assertDatabaseHas('comments', ['id' => $toKeep[0]->id]);
    }

    public function test_bulk_requires_at_least_one_id(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/comments/bulk', [
            'ids'    => [],
            'action' => 'delete',
        ])->assertSessionHasErrors('ids');
    }

    public function test_bulk_rejects_invalid_action(): void
    {
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($admin)->post('/admin/comments/bulk', [
            'ids'    => [$comment->id],
            'action' => 'publish',  // not allowed for comments
        ])->assertSessionHasErrors('action');
    }

    public function test_regular_user_cannot_bulk_comments(): void
    {
        $user = User::factory()->create();
        $comments = Comment::factory()->count(2)->create();

        $this->actingAs($user)->post('/admin/comments/bulk', [
            'ids'    => $comments->pluck('id')->toArray(),
            'action' => 'delete',
        ])->assertForbidden();
    }

    public function test_bulk_flash_message_includes_count(): void
    {
        $admin = User::factory()->admin()->create();
        $comments = Comment::factory()->count(2)->create();

        $this->actingAs($admin)->post('/admin/comments/bulk', [
            'ids'    => $comments->pluck('id')->toArray(),
            'action' => 'delete',
        ])->assertSessionHas('status', __('admin.bulk_deleted', ['count' => 2]));
    }
}
