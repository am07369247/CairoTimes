<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // mass-assignment[control input]

    protected $fillable = [
        'firstname', 'lastname', 'username', 'email', 'email_verified_at', 'password', 'phone',
        'avatar', 'role', 'status', 'bio',
        'email_verification_token', 'email_verification_expires',
        'password_reset_token', 'password_reset_expires'
    ];

    // to Never include them in JSON APIs[control output]

    protected $hidden = [
        'password',
        'email_verification_token',
        'password_reset_token',
    ];

    // MySQL stores TIMESTAMP as a plain text string like "2025-03-14 15:30:00". When you read it in PHP, you get a string
   // $user->email_verification_expires;        // "2025-03-14 15:30:00"
   //$user->email_verification_expires->isPast(); // ERROR: can't call method on string

   // this use Carbon object to handle date and time, so you can call methods like isPast() on it.
    protected $casts = [
        'email_verified_at' => 'datetime',
        'email_verification_expires' => 'datetime',
        'password_reset_expires'     => 'datetime',
        'password' => 'hashed'
    ];

    // By default, every Eloquent model returns 'id'. Overriding it to return 'username' switches your URLs from /users/1 to /users/johndoe, which is more user-friendly and SEO-friendly.

    public function getRouteKeyName(): string
    {
        return 'username';
    }


    // --- Relationships ---

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function bookmarkGroups()
    {
        return $this->hasMany(BookmarkGroup::class);
    }

    // $this->belongsToMany(
    // $relatedModel,     // what's on the other side?
    // $pivotTable,       // which table connects them?
    // $foreignPivotKey,  // which column points back to ME?
    // $relatedPivotKey   // which column points to THE OTHER GUY?
    // );

    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
                    ->withTimestamps();
    }

    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id')
                    ->withTimestamps();
    }
}
