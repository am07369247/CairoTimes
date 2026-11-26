<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\ArticleTag;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleTagFactory extends Factory
{
    protected $model = ArticleTag::class;

    public function definition(): array
    {
        return [
            'article_id' => Article::factory(),
            'tag_id'     => Tag::factory(),
        ];
    }
}
