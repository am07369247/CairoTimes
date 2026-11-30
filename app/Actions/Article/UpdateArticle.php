<?php

namespace App\Actions\Article;

use App\Actions\GenerateUniqueSlug;
use App\Models\Article;

class UpdateArticle
{
    public function __construct(private GenerateUniqueSlug $slug) {}

    public function execute(Article $article, array $data): Article
    {
        $slug = $data['title'] !== $article->title
            ? $this->slug->execute(Article::class, $data['title'], $article->id)
            : $article->slug;

        $article->update([
            'category_id' => $data['category_id'] ?? null,
            'title'       => $data['title'],
            'slug'        => $slug,
            'content'     => $data['content'],
            'status'      => $data['status'],
        ]);

        $article->tags()->sync($data['tags'] ?? []);

        return $article->fresh();
    }
}
