<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Media;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'content', 'status',
    ];


    protected static function booted(): void
    {
        static::deleting(function (Article $article) {
            // search for all media IDs in the article content and delete them like [[media:11]] or [[media:123]] where 123 is the media ID
            preg_match_all('/\[\[media:(\d+)\]\]/', $article->content ?? '', $matches);

            if (! empty($matches[1])) {
                Media::whereIn('id', array_unique($matches[1]))
                    ->get()
                    // each() loops through every Media model in the collection.
                    ->each(fn ($media) => $media->delete());
            }
        });
    }

    // By default, every Eloquent model returns 'id'. Overriding it to return 'slug' switches your URLs from /articles/1 to /articles/my-first-article.

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function tags()
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }


    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    public function media()
    {
        return $this->hasMany(Media::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }
}
