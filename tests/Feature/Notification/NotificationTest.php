<?php

namespace Tests\Feature\Notification;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Follow;
use App\Models\Reaction;
use App\Models\User;
use App\Notifications\NewCommentNotification;
use App\Notifications\NewFollowerNotification;
use App\Notifications\NewReactionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_comment_notifies_article_author(): void
    {
        // intercepts outbound notifications so your test does not send real emails, SMS messages, Slack alerts, or database/broadcast notifications—while letting you assert which notifications were sent, to whom, and with what data.

        Notification::fake();

        $author = User::factory()->create();
        $commenter = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create(['user_id' => $author->id]);

        $this->actingAs($commenter)->post("/articles/{$article->slug}/comments", [
            'content' => 'Great article!',
        ]);

        Notification::assertSentTo($author, NewCommentNotification::class);
    }

    public function test_comment_does_not_notify_self(): void
    {
        Notification::fake();

        $author = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create(['user_id' => $author->id]);

        $this->actingAs($author)->post("/articles/{$article->slug}/comments", [
            'content' => 'Commenting on my own article',
        ]);

        Notification::assertNotSentTo($author, NewCommentNotification::class);
    }

    public function test_reply_notifies_parent_comment_author(): void
    {
        Notification::fake();

        $articleAuthor = User::factory()->create();
        $parentAuthor = User::factory()->create();
        $replier = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create(['user_id' => $articleAuthor->id]);
        $parent = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id'    => $parentAuthor->id,
        ]);

        $this->actingAs($replier)->post("/articles/{$article->slug}/comments", [
            'content'   => 'Nice reply',
            'parent_id' => $parent->id,
        ]);

        Notification::assertSentTo($articleAuthor, NewCommentNotification::class);
        Notification::assertSentTo($parentAuthor, NewCommentNotification::class);
    }

    public function test_reaction_notifies_article_author(): void
    {
        Notification::fake();

        $author = User::factory()->create();
        $reactor = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create(['user_id' => $author->id]);

        $this->actingAs($reactor)->post("/articles/{$article->slug}/react", ['type' => 'like']);

        Notification::assertSentTo($author, NewReactionNotification::class);
    }

    public function test_reaction_does_not_notify_self(): void
    {
        Notification::fake();

        $author = User::factory()->create(['email_verified_at' => now()]);
        $article = Article::factory()->published()->create(['user_id' => $author->id]);

        $this->actingAs($author)->post("/articles/{$article->slug}/react", ['type' => 'love']);

        Notification::assertNotSentTo($author, NewReactionNotification::class);
    }

    public function test_follow_notifies_followed_user(): void
    {
        Notification::fake();

        $follower = User::factory()->create(['email_verified_at' => now()]);
        $target = User::factory()->create();

        $this->actingAs($follower)->post("/users/{$target->username}/follow");

        Notification::assertSentTo($target, NewFollowerNotification::class);
    }

    // Checks the data stored inside a comment notification.
    public function test_new_comment_notification_payload(): void
    {
        $commenter = User::factory()->create([
            'firstname' => 'Jane',
            'lastname'  => 'Doe',
            'username'  => 'janedoe',
        ]);
        $article = Article::factory()->published()->create();
        $comment = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id'    => $commenter->id,
            'content'    => 'Great article!',
        ]);

        $payload = (new NewCommentNotification($comment))->toArray($article->author);

        $this->assertSame('new_comment', $payload['type']);
        $this->assertSame($comment->id, $payload['comment_id']);
        $this->assertSame($article->id, $payload['article_id']);
        $this->assertSame($article->slug, $payload['article_slug']);
        $this->assertSame('Jane Doe', $payload['actor_name']);
        $this->assertSame('janedoe', $payload['actor_username']);
        $this->assertSame('Great article!', $payload['preview']);
    }

    public function test_guest_cannot_view_notifications(): void
    {
        $this->get('/notifications')->assertRedirect('/login');
        $this->getJson('/notifications/dropdown')->assertUnauthorized();
    }

    public function test_user_can_view_notifications_page(): void
    {
        $user = User::factory()->create();
        // Immediately creates a follower notification for that user.
        $user->notifyNow(new NewFollowerNotification(User::factory()->create()));

        $this->actingAs($user)
             ->get('/notifications')
             ->assertOk()
             ->assertSee(__('notifications.title'));
    }

    public function test_dropdown_returns_unread_notifications(): void
    {
        $user = User::factory()->create();
        $user->notifyNow(new NewFollowerNotification(User::factory()->create()));

        $this->actingAs($user)
             ->getJson('/notifications/dropdown')
             ->assertOk()
             ->assertJsonPath('unread_count', 1)
             ->assertJsonCount(1, 'notifications')
             
            // Checks that the first notification has the type new_follower.
            // {
            //     "unread_count": 1,
            //     "notifications": [
            //         {
            //             "id": "abc-123",
            //             "data": {
            //                 "type": "new_follower",
            //                 "actor_name": "Ahmed Ali",
            //                 "actor_username": "ahmed"
            //             }
            //         }
            //     ]
            // }

             ->assertJsonPath('notifications.0.data.type', 'new_follower');
    }

    public function test_user_can_mark_notification_as_read(): void
    {
        $user = User::factory()->create();
        $user->notifyNow(new NewFollowerNotification(User::factory()->create()));
        $notification = $user->notifications()->first();

        $this->actingAs($user)
             ->post("/notifications/{$notification->id}/read")
             ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_cannot_mark_another_users_notification_as_read(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $other->notifyNow(new NewFollowerNotification(User::factory()->create()));
        $notification = $other->notifications()->first();

        $this->actingAs($user)
             ->post("/notifications/{$notification->id}/read")
             ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }
}
