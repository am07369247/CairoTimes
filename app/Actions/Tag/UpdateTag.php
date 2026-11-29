<?php

namespace App\Actions\Tag;

use App\Actions\GenerateUniqueSlug;
use App\Models\Tag;

class UpdateTag
{
    public function __construct(private GenerateUniqueSlug $slug) {}

    public function execute(Tag $tag, array $data): Tag
    {
        $name = $data['name'];

        $tag->update([
            'name' => $name,
            'slug' => $name !== $tag->name
                ? $this->slug->execute(Tag::class, $name, $tag->id)
                : $tag->slug,
        ]);

        return $tag->fresh();
    }
}
