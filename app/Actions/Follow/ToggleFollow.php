<?php

namespace App\Actions\Follow;

use App\Models\Follow;
use App\Models\User;

class ToggleFollow
{
    public function execute(User $follower, User $following): ?Follow
    {
        
        $existing = Follow::where('follower_id', $follower->id)
            ->where('following_id', $following->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return null;
        }

        return Follow::create([
            'follower_id'  => $follower->id,
            'following_id' => $following->id,
        ]);
    }
}
