<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Reaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReactionFactory extends Factory
{
    protected $model = Reaction::class;

    public function definition(): array
    {
        return [
            'user_id'    => User::factory(),
            'article_id' => Article::factory(),
            'type'       => fake()->randomElement(['like', 'love', 'laugh', 'wow', 'sad', 'angry']),
        ];
    }
}
