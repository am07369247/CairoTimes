<?php

namespace App\Actions\Follow;

use App\Models\Follow;
use App\Models\User;
use App\Notifications\NewFollowerNotification;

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

        $follow =  Follow::create([
            'follower_id'  => $follower->id,
            'following_id' => $following->id,
        ]);

        $following->notify(new NewFollowerNotification($follower));

        return $follow;
    }
}
