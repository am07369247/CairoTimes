<?php

namespace App\Actions\Media;

use App\Models\Media;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadMedia
{
    public function execute(User $user, UploadedFile $file): Media
    {
        $mime = $file->getMimeType();
        $type = $this->detectType($mime);
        // Gets the extension from the original uploaded filename.
        $extension = $file->getClientOriginalExtension();
        // UUIDs greatly reduce filename collisions.
        $filename = Str::uuid() . '.' . $extension;
        $folder = "media/uploads/{$user->id}";
        $path = "{$folder}/{$filename}";

        Storage::disk('public')->putFileAs($folder, $file, $filename);

        return Media::create([
            // The uploaded media is not attached to an article yet cuz we save it in the media library first.
            'article_id'    => null,
            'position'      => 0,
            'type'          => $type,
            'disk'          => 'public',
            'path'          => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type'     => $mime,
            'size'          => $file->getSize(),
        ]);
    }

    private function detectType(string $mime): string
    {
        if (str_starts_with($mime, 'image/')) return 'image';
        if (str_starts_with($mime, 'video/')) return 'video';
        return 'audio';
    }
}
