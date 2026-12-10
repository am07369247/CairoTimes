<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'Egypt' => 'egypt',
            'Cairo' => 'cairo',
            'Alexandria' => 'alexandria',
            'Suez Canal' => 'suez-canal',
            'Nile' => 'nile',
            'Mediterranean' => 'mediterranean',
            'Diplomacy' => 'diplomacy',
            'Parliament' => 'parliament',
            'Gaza' => 'gaza',
            'Reconstruction' => 'reconstruction',
            'Economy' => 'economy',
            'Exports' => 'exports',
            'Shipping' => 'shipping',
            'Startups' => 'startups',
            'Fintech' => 'fintech',
            'Artificial Intelligence' => 'artificial-intelligence',
            'Technology' => 'technology',
            'Film' => 'film',
            'Heritage' => 'heritage',
            'Arts' => 'arts',
            'Literature' => 'literature',
            'Al Ahly' => 'al-ahly',
            'Zamalek' => 'zamalek',
            'Football' => 'football',
            'National Team' => 'national-team',
            'Squash' => 'squash',
            'Tourism' => 'tourism',
            'Travel' => 'travel',
            'Fayoum' => 'fayoum',
            'Siwa' => 'siwa',
            'Food' => 'food',
            'Coffee' => 'coffee',
            'Koshari' => 'koshari',
            'Public Spaces' => 'public-spaces',
            'Urbanism' => 'urbanism',
            'Creative Economy' => 'creative-economy',
            'Opinion' => 'opinion',
            'Climate' => 'climate',
            'Water' => 'water',
            'Agriculture' => 'agriculture',
            'Space' => 'space',
            'Social Policy' => 'social-policy',
        ];

        foreach ($tags as $name => $slug) {
            Tag::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }
    }
}
