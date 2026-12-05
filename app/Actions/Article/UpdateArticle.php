<?php

namespace App\Actions\Article;

use App\Actions\GenerateUniqueSlug;
use App\Actions\Media\SyncArticleMedia;
use App\Models\Article;

class UpdateArticle
{
    public function __construct(private GenerateUniqueSlug $slug, private SyncArticleMedia $media) {}

    public function execute(Article $article, array $data): Article
    {
        $slug = $data['title'] !== $article->title
            ? $this->slug->execute(Article::class, $data['title'], $article->id)
            : $article->slug;

        // Capture BEFORE the update.
        $oldContent = $article->content;

        $article->update([
            'category_id' => $data['category_id'] ?? null,
            'title'       => $data['title'],
            'slug'        => $slug,
            'content'     => $data['content'],
            'status'      => $data['status'],
        ]);

        //sync() -> Synchronizes the many-to-many pivot table (typically article_tag) with the given array of tag IDs
        $article->tags()->sync($data['tags'] ?? []);

        // Deletes media whose markers were removed, attaches the rest.
        $this->media->execute($article, $oldContent);

        return $article->fresh();
    }
}
