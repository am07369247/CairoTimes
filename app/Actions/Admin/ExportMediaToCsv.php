<?php

namespace App\Actions\Admin;

use App\Models\Media;
use App\Services\CsvExporter;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportMediaToCsv
{
    public function __construct(private CsvExporter $csv) {}

    public function execute(array $filters): StreamedResponse
    {
        $query = Media::with(['article.author'])->latest();

        $this->applyFilters($query, $filters);

        $headers = [
            'ID', 'Filename', 'Type', 'Size (KB)', 'Uploader', 'Article', 'URL', 'Uploaded',
        ];

        $rows = $query->cursor()->map(fn ($m) => [
            $m->id,
            $m->original_name,
            $m->type,
            // Formats the number to exactly one decimal place.
            number_format($m->size / 1024, 1),
            $m->article?->author
                ? $m->article->author->firstname . ' ' . $m->article->author->lastname
                : '—',
            $m->article?->title ?? 'Unattached',
            Storage::disk($m->disk)->url($m->path),
            $m->created_at->format('Y-m-d H:i:s'),
        ]);

        $filename = 'media-' . now()->format('Y-m-d-His') . '.csv';

        return $this->csv->stream($filename, $headers, $rows);
    }

    private function applyFilters($query, array $filters): void
    {
        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['search'])) {
            $query->where('original_name', 'LIKE', "%{$filters['search']}%");
        }
    }
}
