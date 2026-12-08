<?php

namespace App\Actions\Admin;

use App\Models\Article;

class BulkArticle
{
    public function execute(array $ids, string $action): int
    {
        $articles = Article::whereIn('id', $ids)->get();

        return match ($action) {
            'delete'  => $this->deleteMany($articles),
            'publish' => $this->updateStatusMany($articles, 'published'),
            'draft'   => $this->updateStatusMany($articles, 'draft'),
            'archive' => $this->updateStatusMany($articles, 'archived'),
        };
    }

    private function deleteMany($articles): int
    {
        $count = 0;

        foreach ($articles as $article) {
            $article->delete();  // fires Article::booted → removes media files
            $count++;
        }

        return $count;
    }

    private function updateStatusMany($articles, string $status): int
    {
        return Article::whereIn('id', $articles->pluck('id'))
            ->update(['status' => $status]);
    }
}
