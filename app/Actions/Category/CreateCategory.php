<?php

namespace App\Actions\Category;

use App\Actions\GenerateUniqueSlug;
use App\Models\Category;

class CreateCategory
{
    public function __construct(private GenerateUniqueSlug $slug) {}

    public function execute(array $data): Category
    {
        return Category::create([
            'name'        => $data['name'],
            'slug'        => $this->slug->execute(Category::class, $data['name']),
            'description' => $data['description'] ?? null,
        ]);
    }
}
