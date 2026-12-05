<?php

namespace App\Actions\Article;

use App\Models\Article;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class RenderArticleContent
{
    public function execute(Article $article): string
    {
        // e() Escapes HTML characters to prevent users from injecting dangerous HTML or JavaScript.
        $content = e($article->content ?? '');

        // $matches[0] — Complete matches
        // $matches[1] — Captured media IDs
        if (! preg_match_all('/\[\[media:(\d+)\]\]/', $content, $matches)) {
            // nl2br() converts newlines into HTML <br> tags so paragraphs and line breaks display properly.
            return nl2br($content);
        }

        $mediaIds = array_unique($matches[1]);
        // keyby() organizes the collection using each media record's ID as its key instead of indexes, allowing for quick access to media items by their IDs.
        $media = Media::whereIn('id', $mediaIds)->get()->keyBy('id');

        foreach ($matches[0] as $index => $marker) {
            $id = (int) $matches[1][$index];
            $item = $media->get($id);

            if (! $item) {
                $content = str_replace($marker, '', $content);
                continue;
            }

            $content = str_replace($marker, $this->renderMedia($item), $content);
        }

        return nl2br($content);
    }

    private function renderMedia(Media $media): string
    {
        $url = Storage::disk($media->disk)->url($media->path);
        $alt = e($media->alt_text ?? $media->original_name ?? '');

        return match ($media->type) {
           'image' => "<div class=\"my-6\"><img src=\"{$url}\" alt=\"{$alt}\" class=\"mx-auto block h-auto max-w-full rounded-lg shadow-lg\" loading=\"lazy\"></div>",
            'video' => "<div class=\"my-6\"><video controls preload=\"metadata\" class=\"w-full rounded-lg shadow-lg\"><source src=\"{$url}\" type=\"" . e($media->mime_type) . "\"></video></div>",
            'audio' => "<div class=\"my-6 p-4 bg-gray-50 rounded-lg shadow\"><p class=\"text-sm font-semibold text-gray-700 mb-2\">{$alt}</p><audio controls class=\"w-full\"><source src=\"{$url}\" type=\"" . e($media->mime_type) . "\"></audio></div>",
            default => '',
        };
    }
}
