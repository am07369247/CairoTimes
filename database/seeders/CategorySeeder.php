<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Politics',
                'slug' => 'politics',
                'description' => 'Government, diplomacy, parliament and the decisions shaping Egypt and the region.',
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'description' => 'Markets, trade, investment, the Suez Canal and the companies driving the economy.',
            ],
            [
                'name' => 'Culture',
                'slug' => 'culture',
                'description' => 'Film, literature, music, heritage and the artists defining contemporary Egyptian life.',
            ],
            [
                'name' => 'Sports',
                'slug' => 'sports',
                'description' => "Football, squash, Olympic sport and the stories behind Egypt's teams and athletes.",
            ],
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => "Startups, AI, digital policy and the people building Egypt's tech sector.",
            ],
            [
                'name' => 'Travel',
                'slug' => 'travel',
                'description' => 'Destinations, heritage sites and responsible ways to explore Egypt.',
            ],
            [
                'name' => 'Food & Drink',
                'slug' => 'food-and-drink',
                'description' => 'Recipes, restaurants, street food and the changing way Egypt eats.',
            ],
            [
                'name' => 'Opinion',
                'slug' => 'opinion',
                'description' => 'Analysis, arguments and perspectives on the issues shaping the country.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}
