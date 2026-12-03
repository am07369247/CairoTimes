<?php

namespace Tests\Feature\Comment;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_post_comment(): void
    {
        $article = Article::factory()->published()->create();

        $this->post("/articles/{$article->slug}/comments", [
            'content' => 'Hello',
        ])->assertRedirect('/login');
    }

    public function test_unverified_user_cannot_post_comment(): void
    {
        $user = User::factory()->create();
        $article = Article::factory()->published()->create();

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/comments", ['content' => 'Hello'])
             ->assertForbidden();
    }

    public function test_verified_user_can_post_comment(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();

        $this->actingAs($user)->post("/articles/{$article->slug}/comments", [
            'content' => 'Great article!',
        ]);

        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'user_id'    => $user->id,
            'content'    => 'Great article!',
            'parent_id'  => null,
        ]);
    }

    public function test_user_can_reply_to_comment(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();
        $parent = Comment::factory()->create([
            'article_id' => $article->id,
            'parent_id'  => null,
        ]);

        $this->actingAs($user)->post("/articles/{$article->slug}/comments", [
            'content'   => 'Nice reply',
            'parent_id' => $parent->id,
        ]);

        $this->assertDatabaseHas('comments', [
            'content'   => 'Nice reply',
            'parent_id' => $parent->id,
        ]);
    }

    public function test_cannot_reply_to_comment_on_different_article(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $articleA = Article::factory()->published()->create();
        $articleB = Article::factory()->published()->create();
        $foreignComment = Comment::factory()->create(['article_id' => $articleB->id]);

        $this->actingAs($user)
             ->post("/articles/{$articleA->slug}/comments", [
                 'content'   => 'Fake reply',
                 'parent_id' => $foreignComment->id,
             ])
             ->assertSessionHasErrors('parent_id');

        $this->assertDatabaseMissing('comments', ['content' => 'Fake reply']);
    }

    public function test_content_is_required(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();

        $this->actingAs($user)
             ->post("/articles/{$article->slug}/comments", [])
             ->assertSessionHasErrors('content');
    }


    public function test_non_author_cannot_edit_comment(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();
        $comment = Comment::factory()->create([
            'user_id'    => $author->id,
        ]);

        $this->actingAs($other)
            ->patch("/comments/{$comment->id}", ['content' => 'Impersonation'])
            ->assertForbidden();
    }

    public function test_admin_can_edit_others_comments(): void
    {
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($admin)
            ->patch("/comments/{$comment->id}", ['content' => 'Moderated'])
            ->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'id'      => $comment->id,
            'content' => 'Moderated',
        ]);
    }

    public function test_edit_requires_content(): void
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create(['user_id'    => $user->id]);

        $this->actingAs($user)
            ->patch("/comments/{$comment->id}", ['content' => ''])
            ->assertSessionHasErrors('content');
    }

    public function test_reply_can_be_edited_by_author(): void
    {
        $user = User::factory()->create();
        $parent = Comment::factory()->create();
        $reply = Comment::factory()->create([
            'user_id'    => $user->id,
            'parent_id'  => $parent->id,
            'content'    => 'Original reply',
        ]);

        $this->actingAs($user)->patch("/comments/{$reply->id}", [
            'content' => 'Edited reply',
        ]);

        $this->assertEquals('Edited reply', $reply->fresh()->content);
    }

    public function test_author_can_delete_own_comment(): void
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
             ->delete("/comments/{$comment->id}")
             ->assertRedirect();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_non_author_cannot_delete_comment(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();
        $comment = Comment::factory()->create(['user_id' => $author->id]);

        $this->actingAs($other)
             ->delete("/comments/{$comment->id}")
             ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function test_admin_can_delete_any_comment(): void
    {
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($admin)
             ->delete("/comments/{$comment->id}")
             ->assertRedirect();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_deleting_parent_removes_replies(): void
    {
        $user = User::factory()->create();
        $parent = Comment::factory()->create(['user_id' => $user->id]);
        $reply = Comment::factory()->create(['parent_id' => $parent->id]);

        $this->actingAs($user)->delete("/comments/{$parent->id}");

        $this->assertDatabaseMissing('comments', ['id' => $reply->id]);
    }

    public function test_xss_attempt_is_escaped(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create();

        $this->actingAs($user)->post("/articles/{$article->slug}/comments", [
            'content' => '<script>alert(1)</script>',
        ]);

        // Blade {{ }} passes output through PHP's htmlspecialchars function to prevent Cross-Site Scripting (XSS) attacks,
        $response = $this->get("/articles/{$article->slug}");
        $response->assertDontSee('<script>alert(1)', false);
    }


}
