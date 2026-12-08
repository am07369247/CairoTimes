<?php

namespace App\Actions\Admin;

use App\Models\Article;
use App\Services\CsvExporter;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportArticlesToCsv
{
    public function __construct(private CsvExporter $csv) {}

    public function execute(array $filters): StreamedResponse
    {
        $query = Article::with(['author', 'category'])->latest();

        $this->applyFilters($query, $filters);

        $headers = [
            'ID', 'Title', 'Slug', 'Author', 'Category', 'Status', 'Created',
        ];
        //cursor() executes the query and retrieves database records lazily, one model at a time, this helps reduce memory usage when exporting large datasets.
        //map do some operations on arrays/collections internally without needing a loop!
        $rows = $query->cursor()->map(fn ($a) => [
            $a->id,
            $a->title,
            $a->slug,
            $a->author->firstname . ' ' . $a->author->lastname,
            $a->category?->name ?? '—',
            $a->status,
            $a->created_at->format('Y-m-d H:i:s'),
        ]);

        $filename = 'articles-' . now()->format('Y-m-d-His') . '.csv';
        // calling the stream() method from CsvExporter Service class.
        return $this->csv->stream($filename, $headers, $rows);
    }

    private function applyFilters($query, array $filters): void
    {
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }

        if (! empty($filters['author'])) {
            $query->where('user_id', $filters['author']);
        }

        if (! empty($filters['search'])) {
            $query->where('title', 'LIKE', "%{$filters['search']}%");
        }
    }
}
