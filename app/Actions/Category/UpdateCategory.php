<?php

namespace App\Actions\Category;

use App\Actions\GenerateUniqueSlug;
use App\Models\Category;

class UpdateCategory
{
    public function __construct(private GenerateUniqueSlug $slug) {}

    public function execute(Category $category, array $data): Category
    {
        $name = $data['name'];

        $category->update([
            'name'        => $name,
            'slug'        => $name !== $category->name
                ? $this->slug->execute(Category::class, $name, $category->id)
                : $category->slug,
            'description' => $data['description'] ?? null,
        ]);

        return $category->fresh();
    }
}
