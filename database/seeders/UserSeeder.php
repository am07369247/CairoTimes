<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $users = [
            [
                'firstname' => 'Ahmed',
                'lastname' => 'Maher',
                'username' => 'ahmedmaher',
                'email' => 'ahmed@x.com',
                'role' => 'admin',
                'bio' => 'Editor-in-chief of CairoTimes. Covering Egypt, the Nile and the wider region.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 420,
            ],
            [
                'firstname' => 'Nour',
                'lastname' => 'Hassan',
                'username' => 'nourhassan',
                'email' => 'nour@cairotimes.com',
                'role' => 'admin',
                'bio' => 'Managing editor with a focus on politics, policy and long-form journalism.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 380,
            ],
            [
                'firstname' => 'Salma',
                'lastname' => 'El-Sayed',
                'username' => 'salmaelsayed',
                'email' => 'salma@cairotimes.com',
                'role' => 'user',
                'bio' => 'Politics and diplomacy reporter. Previously based in Cairo and Athens.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 320,
            ],
            [
                'firstname' => 'Omar',
                'lastname' => 'Khaled',
                'username' => 'omarkhaled',
                'email' => 'omar@cairotimes.com',
                'role' => 'user',
                'bio' => 'Business and economy correspondent covering trade, energy and startups.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 300,
            ],
            [
                'firstname' => 'Layla',
                'lastname' => 'Mansour',
                'username' => 'laylamansour',
                'email' => 'layla@cairotimes.com',
                'role' => 'user',
                'bio' => 'Culture editor writing about film, literature, music and the arts.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 280,
            ],
            [
                'firstname' => 'Youssef',
                'lastname' => 'Adel',
                'username' => 'youssefadel',
                'email' => 'youssef@cairotimes.com',
                'role' => 'user',
                'bio' => 'Sports writer covering Egyptian football, squash and Olympic sport.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 260,
            ],
            [
                'firstname' => 'Mariam',
                'lastname' => 'Fathy',
                'username' => 'mariamfathy',
                'email' => 'mariam@cairotimes.com',
                'role' => 'user',
                'bio' => 'Technology and science reporter interested in AI, climate and digital rights.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 240,
            ],
            [
                'firstname' => 'Karim',
                'lastname' => 'Nabil',
                'username' => 'karimnabil',
                'email' => 'karim@cairotimes.com',
                'role' => 'user',
                'bio' => 'Travel and food writer exploring Egypt one neighborhood at a time.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 220,
            ],
            [
                'firstname' => 'Farida',
                'lastname' => 'Samir',
                'username' => 'faridasamir',
                'email' => 'farida@example.com',
                'role' => 'user',
                'bio' => 'Reader, architect and weekend cyclist.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 160,
            ],
            [
                'firstname' => 'Hassan',
                'lastname' => 'Ali',
                'username' => 'hassanali',
                'email' => 'hassan@example.com',
                'role' => 'user',
                'bio' => 'Follows business, trade and anything involving the Suez Canal.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 150,
            ],
            [
                'firstname' => 'Dina',
                'lastname' => 'Mostafa',
                'username' => 'dinamostafa',
                'email' => 'dina@example.com',
                'role' => 'user',
                'bio' => "Film lover and regular at Cairo's independent cinemas.",
                'verified' => true,
                'status' => 'active',
                'days_ago' => 140,
            ],
            [
                'firstname' => 'Tarek',
                'lastname' => 'Ibrahim',
                'username' => 'tarekibrahim',
                'email' => 'tarek@example.com',
                'role' => 'user',
                'bio' => 'Economist and long-time reader of CairoTimes.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 130,
            ],
            [
                'firstname' => 'Rania',
                'lastname' => 'Fouad',
                'username' => 'raniafouad',
                'email' => 'rania@example.com',
                'role' => 'user',
                'bio' => 'Food writer, home cook and collector of family recipes.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 120,
            ],
            [
                'firstname' => 'Mahmoud',
                'lastname' => 'Zaki',
                'username' => 'mahmoudzaki',
                'email' => 'mahmoud@example.com',
                'role' => 'user',
                'bio' => 'Football fan, podcast listener and amateur photographer.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 100,
            ],
            [
                'firstname' => 'Aya',
                'lastname' => 'Sherif',
                'username' => 'ayasherif',
                'email' => 'aya@example.com',
                'role' => 'user',
                'bio' => 'Reads across culture, travel and science.',
                'verified' => true,
                'status' => 'active',
                'days_ago' => 80,
            ],
            [
                'firstname' => 'Khaled',
                'lastname' => 'Gamal',
                'username' => 'khaledgamal',
                'email' => 'khaled@example.com',
                'role' => 'user',
                'bio' => 'Software engineer and startup watcher.',
                'verified' => false,
                'status' => 'active',
                'days_ago' => 50,
            ],
            [
                'firstname' => 'Mona',
                'lastname' => 'Adel',
                'username' => 'monaadel',
                'email' => 'mona@example.com',
                'role' => 'user',
                'bio' => 'Account suspended pending a community guidelines review.',
                'verified' => true,
                'status' => 'suspended',
                'days_ago' => 90,
            ],
        ];

        foreach ($users as $data) {
            $createdAt = now()->subDays($data['days_ago']);

            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'firstname' => $data['firstname'],
                    'lastname' => $data['lastname'],
                    'username' => $data['username'],
                    'password' => $password,
                    'role' => $data['role'],
                    'status' => $data['status'],
                    'bio' => $data['bio'],
                    'email_verified_at' => $data['verified'] ? $createdAt->copy()->addHours(3) : null,
                ]
            );

            if ($user->wasRecentlyCreated) {
                $user->forceFill([
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ])->saveQuietly();
            }
        }

        $this->seedContributors($password);
        $this->seedReaders($password);
    }

    /**
     * Additional newsroom contributors so the scaled dataset has believable bylines.
     */
    private function seedContributors(string $password): void
    {
        $contributors = [
            [
                'firstname' => 'Hana',
                'lastname' => 'Abdel Rahman',
                'username' => 'hanaabdelrahman',
                'email' => 'hana@cairotimes.com',
                'bio' => 'Politics reporter covering parliament, social policy and the cabinet.',
                'days_ago' => 210,
            ],
            [
                'firstname' => 'Mostafa',
                'lastname' => 'Refaat',
                'username' => 'mostafarefaat',
                'email' => 'mostafa@cairotimes.com',
                'bio' => 'Political correspondent focused on elections, parties and local government.',
                'days_ago' => 200,
            ],
            [
                'firstname' => 'Heba',
                'lastname' => 'Nasser',
                'username' => 'hebanasser',
                'email' => 'heba@cairotimes.com',
                'bio' => 'Business reporter covering banking, credit and small enterprise.',
                'days_ago' => 195,
            ],
            [
                'firstname' => 'Ziad',
                'lastname' => 'El-Masry',
                'username' => 'ziadelmasry',
                'email' => 'ziad@cairotimes.com',
                'bio' => 'Energy and industry correspondent writing about the Suez Canal and manufacturing.',
                'days_ago' => 185,
            ],
            [
                'firstname' => 'Nada',
                'lastname' => 'Kamel',
                'username' => 'nadakamel',
                'email' => 'nada@cairotimes.com',
                'bio' => 'Music and visual arts writer based in Cairo.',
                'days_ago' => 175,
            ],
            [
                'firstname' => 'Yara',
                'lastname' => 'Abdel Aziz',
                'username' => 'yaraabdelaziz',
                'email' => 'yara@cairotimes.com',
                'bio' => 'Culture reporter covering books, heritage and the creative economy.',
                'days_ago' => 170,
            ],
            [
                'firstname' => 'Ahmed',
                'lastname' => 'Sabry',
                'username' => 'ahmedsabry',
                'email' => 'ahmed.sabry@cairotimes.com',
                'bio' => 'Sports reporter covering the Egyptian Premier League and the national team.',
                'days_ago' => 165,
            ],
            [
                'firstname' => 'Kareem',
                'lastname' => 'El-Din',
                'username' => 'kareemeldin',
                'email' => 'kareem@cairotimes.com',
                'bio' => 'Multi-platform sports writer interested in data and fan culture.',
                'days_ago' => 155,
            ],
            [
                'firstname' => 'Rana',
                'lastname' => 'El-Gohary',
                'username' => 'ranaelgohary',
                'email' => 'rana@cairotimes.com',
                'bio' => 'Technology reporter covering startups, fintech and digital policy.',
                'days_ago' => 150,
            ],
            [
                'firstname' => 'Menna',
                'lastname' => 'Habib',
                'username' => 'mennahabib',
                'email' => 'menna@cairotimes.com',
                'bio' => 'Science and climate writer following water, agriculture and space.',
                'days_ago' => 145,
            ],
            [
                'firstname' => 'Mohamed',
                'lastname' => 'Tawfik',
                'username' => 'mohamedtawfik',
                'email' => 'tawfik@cairotimes.com',
                'bio' => "Travel writer documenting Egypt's deserts, coasts and heritage sites.",
                'days_ago' => 135,
            ],
            [
                'firstname' => 'Salma',
                'lastname' => 'Younis',
                'username' => 'salmayounis',
                'email' => 'salma.younis@cairotimes.com',
                'bio' => 'Food writer exploring recipes, restaurants and the people behind them.',
                'days_ago' => 125,
            ],
            [
                'firstname' => 'Ali',
                'lastname' => 'El-Shazly',
                'username' => 'alielshazly',
                'email' => 'ali@cairotimes.com',
                'bio' => 'Opinion editor writing about cities, transport and public policy.',
                'days_ago' => 115,
            ],
        ];

        foreach ($contributors as $data) {
            $createdAt = now()->subDays($data['days_ago']);

            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'firstname' => $data['firstname'],
                    'lastname' => $data['lastname'],
                    'username' => $data['username'],
                    'password' => $password,
                    'role' => 'user',
                    'status' => 'active',
                    'bio' => $data['bio'],
                    'email_verified_at' => $createdAt->copy()->addHours(4),
                ]
            );

            if ($user->wasRecentlyCreated) {
                $user->forceFill([
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ])->saveQuietly();
            }
        }
    }

    /**
     * Generate a realistic reader base to scale the community around the newsroom.
     */
    private function seedReaders(string $password): void
    {
        $firstNames = [
            'Mariam', 'Youssef', 'Salma', 'Omar', 'Nour', 'Karim', 'Layla', 'Ahmed',
            'Farida', 'Hassan', 'Dina', 'Tarek', 'Rania', 'Mahmoud', 'Aya', 'Khaled',
            'Mona', 'Yara', 'Hana', 'Nada', 'Heba', 'Menna', 'Sara', 'Alaa',
            'Dalia', 'Ghada', 'Reem', 'Shaimaa', 'Nesma', 'Marwa', 'Doaa', 'Basma',
            'Sherif', 'Amr', 'Hany', 'Sameh', 'Walid', 'Nader', 'Fady', 'Mina',
            'Ayman', 'Hesham', 'Ramy', 'Ibrahim', 'Adel', 'Mohamed', 'Ali', 'Mostafa',
        ];

        $lastNames = [
            'Abdelaziz', 'Fahmy', 'El-Sherif', 'Mansour', 'Khalil', 'Farouk',
            'El-Masry', 'Sabry', 'Kamel', 'Younis', 'Habib', 'Nasser', 'Refaat',
            'El-Gohary', 'Tawfik', 'Zaki', 'Fouad', 'Ibrahim', 'Mostafa', 'Adel',
            'Samir', 'Ali', 'Hassan', 'El-Sayed', 'Rashad', 'Hegazy', 'Shoukry',
            'Abdel Hamid', 'El-Badry', 'Salem', 'Gaber', 'Sultan', 'Riad', 'Aziz',
            'Hafez', 'Mekawy', 'Qenawy', 'Sobhy', 'Lotfy', 'Barakat',
        ];

        $bios = [
            'Longtime reader interested in politics and the Nile.',
            'Cairo resident following culture, film and the arts.',
            'Economist who reads the business section first.',
            'Football fan and weekend photographer.',
            'Software engineer interested in AI and digital rights.',
            'Traveler collecting ideas for the next long weekend.',
            'Home cook and food writer in the making.',
            'Architect interested in cities and public space.',
            'Teacher following education and social policy.',
            'Reader based in Alexandria, usually up early with coffee.',
            'Doctor who follows health, science and climate coverage.',
            'Small business owner in Giza with a soft spot for long reads.',
        ];

        for ($index = 0; $index < 140; $index++) {
            $first = $firstNames[$index % count($firstNames)];
            $last = $lastNames[intdiv($index, count($firstNames)) % count($lastNames)];

            $handle = Str::slug($first.' '.$last, '');
            $emailHandle = Str::slug($first.' '.$last, '.');

            $createdAt = now()->subDays(20 + (($index * 17) % 380));

            $user = User::firstOrCreate(
                ['email' => $emailHandle.$index.'@example.com'],
                [
                    'firstname' => $first,
                    'lastname' => $last,
                    'username' => $handle.$index,
                    'password' => $password,
                    'role' => 'user',
                    'status' => $index > 0 && $index % 23 === 0 ? 'suspended' : 'active',
                    'bio' => $bios[$index % count($bios)],
                    'email_verified_at' => $index % 6 === 0 ? null : $createdAt->copy()->addHours(6),
                ]
            );

            if ($user->wasRecentlyCreated) {
                $user->forceFill([
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ])->saveQuietly();
            }
        }
    }
}
