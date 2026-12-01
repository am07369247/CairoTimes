<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\ReactionType;

class Reaction extends Model
{
     use HasFactory;

    protected $fillable = ['user_id', 'article_id', 'type'];

    protected function casts(): array
    {
        return [
            // It tells Laravel to automatically convert the type database column into a ReactionType enum instance when reading from the database to have more control over it!
            'type' => ReactionType::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
