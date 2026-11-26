<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'article_id' => Article::factory(),
            'user_id'    => User::factory(),
            'parent_id'  => null,
            'content'    => fake()->paragraph(),
        ];
    }

    public function replyTo(Comment $parent): static
    {
        return $this->state(fn () => [
            // cuz both parent and reply comment should belong to the same article
            'article_id' => $parent->article_id,
            'parent_id'  => $parent->id,
        ]);
    }
}
