<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Media;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        $covers = [
            'egypt-greece-maritime-cooperation' => ['#1e1b4b', '#831843'],
            'egypt-non-oil-exports-record' => ['#052e16', '#065f46'],
            'downtown-cairo-cinemas-return' => ['#4c1d95', '#9d174d'],
            'al-ahly-zamalek-cairo-derby' => ['#7c2d12', '#be123c'],
            'egypt-national-ai-strategy' => ['#0c4a6e', '#4c1d95'],
            'fayoum-desert-lakes-weekend' => ['#164e63', '#0f766e'],
            'cairo-specialty-coffee-wave' => ['#78350f', '#9d174d'],
            'cairo-public-spaces-matter' => ['#1f2937', '#7f1d1d'],
        ];

        foreach ($covers as $slug => [$from, $to]) {
            $article = Article::with('category')->where('slug', $slug)->first();

            if (! $article) {
                continue;
            }

            $this->storeCover($article, $from, $to);
        }

        $this->seedGeneratedCovers(80);
        $this->restoreCoverMarkers();
    }

    /**
     * Article updates rewrite content, so make sure every existing cover is still embedded.
     */
    private function restoreCoverMarkers(): void
    {
        $articles = Article::whereHas('media', fn ($query) => $query->where('path', 'like', 'media/covers/%'))
            ->get();

        foreach ($articles as $article) {
            $media = $article->media()
                ->where('path', 'like', 'media/covers/%')
                ->orderBy('position')
                ->first();

            if (! $media) {
                continue;
            }

            $marker = "[[media:{$media->id}]]";

            if (! str_contains($article->content ?? '', $marker)) {
                $article->content = $marker."\n\n".$article->content;
                $article->saveQuietly();
            }
        }
    }

    /**
     * Give a share of the scaled archive a branded cover image.
     */
    private function seedGeneratedCovers(int $target): void
    {
        $palettes = [
            'politics' => ['#1e1b4b', '#831843'],
            'business' => ['#052e16', '#065f46'],
            'culture' => ['#4c1d95', '#9d174d'],
            'sports' => ['#7c2d12', '#be123c'],
            'technology' => ['#0c4a6e', '#4c1d95'],
            'travel' => ['#164e63', '#0f766e'],
            'food-and-drink' => ['#78350f', '#9d174d'],
            'opinion' => ['#1f2937', '#7f1d1d'],
        ];

        $existing = Media::where('path', 'like', 'media/covers/%')->count();
        $remaining = max(0, $target - $existing);

        if ($remaining === 0) {
            return;
        }

        $articles = Article::with('category')
            ->where('status', 'published')
            ->whereDoesntHave('media')
            ->orderBy('id')
            ->take($remaining)
            ->get();

        foreach ($articles as $article) {
            [$from, $to] = $palettes[$article->category?->slug] ?? ['#1f2937', '#831843'];

            $this->storeCover($article, $from, $to);
        }
    }

    private function storeCover(Article $article, string $from, string $to): void
    {
        $path = "media/covers/{$article->slug}.svg";

        $svg = $this->renderCover(
            $article->title,
            $article->category?->name ?? 'CairoTimes',
            $from,
            $to
        );

        Storage::disk('public')->put($path, $svg);

        $media = Media::firstOrCreate(
            [
                'article_id' => $article->id,
                'path' => $path,
            ],
            [
                'type' => 'image',
                'disk' => 'public',
                'original_name' => "{$article->slug}.svg",
                'mime_type' => 'image/svg+xml',
                'size' => strlen($svg),
                'position' => 0,
                'alt_text' => 'Cover illustration for '.$article->title,
            ]
        );

        $marker = "[[media:{$media->id}]]";

        if (! str_contains($article->content ?? '', $marker)) {
            $article->content = $marker."\n\n".$article->content;
            $article->saveQuietly();
        }
    }

    private function renderCover(string $title, string $category, string $from, string $to): string
    {
        $lines = $this->wrapTitle($title);
        $titleMarkup = '';

        foreach ($lines as $index => $line) {
            $y = 310 + ($index * 76);

            $titleMarkup .= sprintf(
                '<text x="80" y="%d" fill="#ffffff" font-family="Arial, Helvetica, sans-serif" font-size="62" font-weight="700">%s</text>',
                $y,
                htmlspecialchars($line, ENT_QUOTES | ENT_XML1, 'UTF-8')
            );
        }

        $category = htmlspecialchars(strtoupper($category), ENT_QUOTES | ENT_XML1, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="675" viewBox="0 0 1200 675">
    <defs>
        <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="{$from}"/>
            <stop offset="100%" stop-color="{$to}"/>
        </linearGradient>
        <radialGradient id="glow" cx="50%" cy="50%" r="50%">
            <stop offset="0%" stop-color="#f472b6" stop-opacity=".55"/>
            <stop offset="100%" stop-color="#f472b6" stop-opacity="0"/>
        </radialGradient>
    </defs>

    <rect width="1200" height="675" fill="url(#bg)"/>
    <circle cx="1040" cy="90" r="360" fill="url(#glow)"/>

    <g opacity=".1" stroke="#ffffff" stroke-width="1">
        <path d="M0 135H1200M0 270H1200M0 405H1200M0 540H1200"/>
        <path d="M300 0V675M600 0V675M900 0V675"/>
    </g>

    <text x="80" y="110" fill="#f9a8d4" font-family="Arial, Helvetica, sans-serif" font-size="22" font-weight="700" letter-spacing="8">CAIROTIMES</text>
    <text x="80" y="205" fill="#ffffff" fill-opacity=".62" font-family="Arial, Helvetica, sans-serif" font-size="20" font-weight="700" letter-spacing="5">{$category}</text>

    {$titleMarkup}

    <rect x="80" y="615" width="120" height="4" fill="#f472b6"/>
    <text x="80" y="650" fill="#ffffff" fill-opacity=".55" font-family="Arial, Helvetica, sans-serif" font-size="16" letter-spacing="4">INDEPENDENT JOURNALISM FROM CAIRO</text>
</svg>
SVG;
    }

    /**
     * @return array<int, string>
     */
    private function wrapTitle(string $title): array
    {
        $words = preg_split('/\s+/', trim($title)) ?: [];
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            $candidate = $line === '' ? $word : $line.' '.$word;

            if (mb_strlen($candidate) > 26 && $line !== '') {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $candidate;
            }
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        if (count($lines) > 4) {
            $lines = array_slice($lines, 0, 4);
            $lines[3] = rtrim($lines[3], '.') . '…';
        }

        return $lines;
    }
}
