<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id', 'type', 'disk', 'path', 'original_name',
        'mime_type', 'size', 'alt_text',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
