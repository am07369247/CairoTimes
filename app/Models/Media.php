<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id', 'type', 'disk', 'path', 'original_name',
        'mime_type', 'size', 'position', 'alt_text',
    ];

    protected static function booted(): void
    {
        // This is a Laravel Eloquent event.
        static::deleting(function (Media $media) {
            if ($media->path && Storage::disk($media->disk)->exists($media->path)) {
                Storage::disk($media->disk)->delete($media->path);
            }
        });
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
