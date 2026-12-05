<?php

namespace App\Actions\Media;

use App\Models\Article;
use App\Models\Media;

class SyncArticleMedia
{
    /**
     * Attach media referenced in the article content and delete media that
     * were removed from it.
     */
    public function execute(Article $article, ?string $oldContent = null): void
    {
        $oldIds = $this->extractIds($oldContent);
        $newIds = $this->extractIds($article->content);

        // Mark every media item still referenced by this article.
        if ($newIds !== []) {
            Media::whereIn('id', $newIds)->update(['article_id' => $article->id]);
        }

        // IDs that existed before the update but not anymore.
        $removedIds = array_diff($oldIds, $newIds);

        if ($removedIds === []) {
            return;
        }

        // Each media belongs to exactly one article, so delete it.
        Media::whereIn('id', $removedIds)
            ->get()
            ->each(fn (Media $media) => $media->delete());
    }

    private function extractIds(?string $content): array
    {
        if (! is_string($content) || ! preg_match_all('/\[\[media:(\d+)\]\]/', $content, $matches)) {
            return [];
        }

        // intval() converts strings to integers then array_unique() removes duplicates.
        return array_values(array_unique(array_map('intval', $matches[1])));
    }
}
