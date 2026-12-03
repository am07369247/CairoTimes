<?php

namespace App\Notifications;

use App\Models\Reaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewReactionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Reaction $reaction) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'           => 'new_reaction',
            'reaction_type'  => $this->reaction->type->value,
            'article_id'     => $this->reaction->article_id,
            'article_slug'   => $this->reaction->article->slug,
            'article_title'  => $this->reaction->article->title,
            'actor_name'     => $this->reaction->user->firstname . ' ' . $this->reaction->user->lastname,
            'actor_username' => $this->reaction->user->username,
        ];
    }
}
