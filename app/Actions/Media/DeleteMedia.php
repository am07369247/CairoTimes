<?php

namespace App\Actions\Media;

use App\Models\Article;
use App\Models\Media;
use Illuminate\Support\Facades\DB;

class DeleteMedia
{
    public function execute(Media $media): void
    {
        // A transaction means:
        // - If everything succeeds, Laravel commits the database changes.
        // - If an exception occurs, Laravel rolls back the database changes.

        DB::transaction(function () use ($media) {
            $this->removeMarkerFromArticles($media);

            // Media::booted deleting hook removes the file from disk
            $media->delete();
        });
    }

    private function removeMarkerFromArticles(Media $media): void
    {
        $marker = "[[media:{$media->id}]]";

        Article::where('content', 'LIKE', "%{$marker}%")
            // Instead of loading every matching article into memory:
            // - 100 means retrieve up to 100 articles per batch.
            // - $articles is the current batch (a Laravel Collection).
            // - use ($marker) makes the marker available inside the callback.

            // chunkById is more efficient than get() because it doesn't load all matching articles into memory at once.
            ->chunkById(100, function ($articles) use ($marker) {
                foreach ($articles as $article) {
                    $newContent = str_replace($marker, '', $article->content);

                    // Clean up extra blank lines the marker left behind
                    $newContent = preg_replace("/\n{3,}/", "\n\n", $newContent);
                    $newContent = trim($newContent);

                    $article->update(['content' => $newContent]);
                }
            });
    }
}
