<?php

namespace App\Actions\Admin;

use App\Actions\Media\DeleteMedia;
use App\Models\Media;
use App\Models\User;

class DeleteMediaAsAdmin
{
    public function __construct(private DeleteMedia $deleteMedia) {}

    public function execute(User $admin, Media $media): void
    {
        // The core deletion logic lives in DeleteMedia.
        $this->deleteMedia->execute($media);
    }
}
