<?php

namespace App\Notifications;

use App\Models\Comment;

// It provides methods for configuring queued notifications, such as delaying them or assigning them to a particular queue.
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Comment $comment) {}

    // This method tells Laravel how the notification should be delivered. In this case, it specifies that the notification should be stored in the database.
    //database channel can be mail,broadcast or vonage.
    public function via(object $notifiable): array
    {
        return ['database'];
    }
    // $notifiable-> it's the user who receives the notification.

    // think of this function as preparing the notification's payload.
    public function toArray(object $notifiable): array
    {
        // the JSON stored in notifications.data. Contains everything the UI needs to render without hitting other tables.
        return [
            'type'        => 'new_comment',
            'comment_id'  => $this->comment->id,
            'article_id'  => $this->comment->article_id,
            'article_slug' => $this->comment->article->slug,
            'actor_name'  => $this->comment->user->firstname . ' ' . $this->comment->user->lastname,
            'actor_username' => $this->comment->user->username,
            // Truncates the comment content to 80 characters for a preview in the notification.
            'preview'     => str($this->comment->content)->limit(80)->toString(),
        ];
    }
}
