<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateProfile
{
    public function execute(User $user, array $data): User
    {
        if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
            $data['avatar'] = $this->handleAvatar($user, $data['avatar']);
        }

        if (empty($data['password'])) {
            // clear password variable from $data preventing overwritting it by blank value!
            unset($data['password']);
        }

        $user->update($data);

        return $user->fresh();
    }

    private function handleAvatar(User $user, UploadedFile $file): string
    {
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        
        // php artisan storage:link
        // creates a symlink public/storage → storage/app/public. Now /storage/avatars/xyz.jpg serves storage/app/public/avatars/xyz.jpg
        // Why this pattern exists: the storage/ folder should never be web-accessible directly (for security — some files are private). Only the public/ part is exposed via the symlink. Without the symlink, avatars won't load.

        return $file->store('avatars', 'public');
    }
}
