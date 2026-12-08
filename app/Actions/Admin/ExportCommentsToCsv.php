<?php

namespace App\Actions\Admin;

use App\Models\Comment;
use App\Services\CsvExporter;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportCommentsToCsv
{
    public function __construct(private CsvExporter $csv) {}

    public function execute(array $filters): StreamedResponse
    {
        $query = Comment::with(['user', 'article'])->latest();

        $this->applyFilters($query, $filters);

        $headers = [
            'ID', 'Article', 'Author', 'Email', 'Content', 'Reply To', 'Created',
        ];

        $rows = $query->cursor()->map(fn ($c) => [
            $c->id,
            $c->article->title,
            $c->user->firstname . ' ' . $c->user->lastname,
            $c->user->email,
            $c->content,
            $c->parent_id ? '#' . $c->parent_id : 'Top level',
            $c->created_at->format('Y-m-d H:i:s'),
        ]);

        $filename = 'comments-' . now()->format('Y-m-d-His') . '.csv';

        return $this->csv->stream($filename, $headers, $rows);
    }

    private function applyFilters($query, array $filters): void
    {
        if (! empty($filters['article'])) {
            $query->where('article_id', $filters['article']);
        }

        if (! empty($filters['search'])) {
            $query->where('content', 'LIKE', "%{$filters['search']}%");
        }

        if (! empty($filters['top_level'])) {
            $query->whereNull('parent_id');
        }
    }
}
