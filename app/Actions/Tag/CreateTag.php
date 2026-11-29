<?php

namespace App\Actions\Tag;

use App\Actions\GenerateUniqueSlug;
use App\Models\Tag;

class CreateTag
{
    public function __construct(private GenerateUniqueSlug $slug) {}

    public function execute(array $data): Tag
    {
        return Tag::create([
            'name' => $data['name'],
            'slug' => $this->slug->execute(Tag::class, $data['name']),
        ]);
    }
}
