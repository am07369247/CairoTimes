<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['article_id', 'user_id', 'parent_id', 'content'];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // "Who is my parent?" (pointing up)
    public function parent()
    {
        // Why the explicit 'parent_id': Laravel's default guess for belongsTo(Comment::class) would be comment_id — but your column is parent_id. So you pass it explicitly.
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    // "Who are my children?" (pointing down)
    // here's we can have multiple replies to a comment at the same level, so we use hasMany instead of belongsTo
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }
}
