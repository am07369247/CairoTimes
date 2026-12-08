<?php

namespace App\Services;

// A Service groups multiple related operations around a domain entity, while an Action encapsulates a single, specific task.
// CsvExporter is a service because it provides reusable CSV-export functionality.

use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExporter
{
    // we use [iterable] instead of array cuz it accepts both objects & arrays!
    //StreamedResponse -> Meaning Laravel will send the generated CSV as a streamed HTTP response.
    public function stream(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM — Excel needs this to display Arabic correctly
            fwrite($out, "\xEF\xBB\xBF");

            // fputcsv() writes an array as a CSV row.
            fputcsv($out, $headers);

            foreach ($rows as $row) {
                fputcsv($out, $row);
            }

            fclose($out);
           // Setting the download filename and headers
        }, $filename, [
            // Tells the browser that response contains CSV data + encoding UTF-8
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
