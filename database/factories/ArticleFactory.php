<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        $title = fake()->sentence();

        return [
            'user_id'     => User::factory(),
            'category_id' => Category::factory(),
            'title'       => $title,
            'slug'        => Str::slug($title) . '-' .
            //fake()->unique()->numerify('####')	Random 4-digit number, unique per run
            fake()->unique()->numerify('####'),
            'content'     => fake()->paragraphs(5, true),
            'status'      => 'draft',
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => 'published']);
    }

    public function archived(): static
    {
        return $this->state(fn () => ['status' => 'archived']);
    }
}
