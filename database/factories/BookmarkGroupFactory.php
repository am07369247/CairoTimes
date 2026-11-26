<?php

namespace Database\Factories;

use App\Models\BookmarkGroup;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookmarkGroupFactory extends Factory
{
    protected $model = BookmarkGroup::class;

    public function definition(): array
    {
        return [
            'user_id'     => User::factory(),
            'name'        => fake()->words(3, true),
            'description' => fake()->optional()->sentence(),
        ];
    }
}
