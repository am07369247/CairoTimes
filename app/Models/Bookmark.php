<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bookmark extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'article_id', 'bookmark_group_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function group()
    {
        // return $this->belongsTo(BookmarkGroup::class);

        // we can do like above and it will work because Laravel will guess the foreign key name as 'bookmark_group_id' from the method name 'group'.

        // But passing it explicitly is clearer — a junior reader of your code doesn't have to know the guessing rules. Keep the explicit 'bookmark_group_id' for readability. It costs nothing.

        return $this->belongsTo(BookmarkGroup::class, 'bookmark_group_id');
    }
}
