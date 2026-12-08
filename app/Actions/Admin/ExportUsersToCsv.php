<?php

namespace App\Actions\Admin;

use App\Models\User;
use App\Services\CsvExporter;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportUsersToCsv
{
    public function __construct(private CsvExporter $csv) {}

    public function execute(array $filters): StreamedResponse
    {
        $query = User::withCount(['articles', 'comments'])->latest();

        $this->applyFilters($query, $filters);

        $headers = [
            'ID', 'First Name', 'Last Name', 'Username', 'Email', 'Phone',
            'Role', 'Status', 'Articles', 'Comments', 'Registered',
        ];

        $rows = $query->cursor()->map(fn ($u) => [
            $u->id,
            $u->firstname,
            $u->lastname,
            $u->username,
            $u->email,
            $u->phone ?? '—',
            $u->role,
            $u->status,
            $u->articles_count,
            $u->comments_count,
            $u->created_at->format('Y-m-d H:i:s'),
        ]);

        $filename = 'users-' . now()->format('Y-m-d-His') . '.csv';

        return $this->csv->stream($filename, $headers, $rows);
    }

    private function applyFilters($query, array $filters): void
    {
        if (! empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('firstname', 'LIKE', "%{$filters['search']}%")
                  ->orWhere('lastname', 'LIKE', "%{$filters['search']}%")
                  ->orWhere('email', 'LIKE', "%{$filters['search']}%")
                  ->orWhere('username', 'LIKE', "%{$filters['search']}%");
            });
        }
    }
}
