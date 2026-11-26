<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Bookmark;
use App\Models\BookmarkGroup;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookmarkFactory extends Factory
{
    protected $model = Bookmark::class;

    public function definition(): array
    {
        return [
            'user_id'           => User::factory(),
            'article_id'        => Article::factory(),
            'bookmark_group_id' => null,
        ];
    }

    public function inGroup(BookmarkGroup $group): static
    {
        return $this->state(fn () => [
            // bookmark already has some assigned user & when we assign group it must be owned by that user.
            'user_id'           => $group->user_id,
            'bookmark_group_id' => $group->id,
        ]);
    }
}
