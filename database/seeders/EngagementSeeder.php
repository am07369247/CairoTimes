<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Bookmark;
use App\Models\BookmarkGroup;
use App\Models\Comment;
use App\Models\Follow;
use App\Models\Reaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class EngagementSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedComments();
        $this->seedGeneratedComments();
        $this->seedReactions();
        $this->seedBookmarks();
        $this->seedFollows();
    }

    private function seedComments(): void
    {
        $comments = [
            'egypt-greece-maritime-cooperation' => [
                [
                    'user' => 'farida@example.com',
                    'hours_after' => 5,
                    'content' => "Good to see practical cooperation on search and rescue. The environmental angle deserves more attention.",
                    'replies' => [
                        [
                            'user' => 'hassan@example.com',
                            'hours_after' => 2,
                            'content' => "Agreed. Joint monitoring of shipping emissions would be a useful next step.",
                        ],
                    ],
                ],
                [
                    'user' => 'tarek@example.com',
                    'hours_after' => 9,
                    'content' => "Energy and maritime security are increasingly linked. This agreement should be judged by what it delivers at sea.",
                ],
            ],
            'parliament-social-protection-package' => [
                [
                    'user' => 'dina@example.com',
                    'hours_after' => 4,
                    'content' => "The school meals component is long overdue. Implementation will be the real test.",
                ],
                [
                    'user' => 'hassan@example.com',
                    'hours_after' => 7,
                    'content' => "Digitizing enrollment should reduce duplication, but rural internet coverage is still a barrier.",
                    'replies' => [
                        [
                            'user' => 'rania@example.com',
                            'hours_after' => 3,
                            'content' => "Exactly. My family in Sharqia still has to travel to complete paperwork.",
                        ],
                    ],
                ],
            ],
            'cairo-gaza-reconstruction-talks' => [
                [
                    'user' => 'aya@example.com',
                    'hours_after' => 6,
                    'content' => "Any reconstruction plan needs transparent procurement from day one.",
                ],
                [
                    'user' => 'tarek@example.com',
                    'hours_after' => 8,
                    'content' => "Water and electricity first is the right order.",
                ],
            ],
            'egypt-non-oil-exports-record' => [
                [
                    'user' => 'hassan@example.com',
                    'hours_after' => 3,
                    'content' => "Good news, but smaller exporters still wait months for customs refunds.",
                ],
                [
                    'user' => 'tarek@example.com',
                    'hours_after' => 6,
                    'content' => "The pound stability point is key. Volatility makes long-term contracts almost impossible.",
                ],
            ],
            'suez-canal-revenue-rebounds' => [
                [
                    'user' => 'tarek@example.com',
                    'hours_after' => 5,
                    'content' => "The Red Sea disruption is far from over. One month of recovery is not a trend.",
                ],
                [
                    'user' => 'farida@example.com',
                    'hours_after' => 9,
                    'content' => "The logistics zone could be transformative if it connects properly to rail.",
                ],
            ],
            'cairo-startups-venture-capital' => [
                [
                    'user' => 'aya@example.com',
                    'hours_after' => 4,
                    'content' => "Fintech for small merchants is the most interesting part of this.",
                ],
                [
                    'user' => 'dina@example.com',
                    'hours_after' => 7,
                    'content' => "Would like to see more detail on how much of this capital stays in Egypt.",
                ],
            ],
            'downtown-cairo-cinemas-return' => [
                [
                    'user' => 'dina@example.com',
                    'hours_after' => 2,
                    'content' => "This is the best news I have read all week. Downtown needs this.",
                    'replies' => [
                        [
                            'user' => 'layla@cairotimes.com',
                            'hours_after' => 1,
                            'content' => "Hope to see you at the opening weekend.",
                        ],
                    ],
                ],
                [
                    'user' => 'farida@example.com',
                    'hours_after' => 5,
                    'content' => "Please keep the ticket prices accessible for students.",
                ],
            ],
            'cairo-film-festival-new-arab-voices' => [
                [
                    'user' => 'dina@example.com',
                    'hours_after' => 3,
                    'content' => "The documentary section sounds especially strong this year.",
                ],
                [
                    'user' => 'aya@example.com',
                    'hours_after' => 6,
                    'content' => "Would love more coverage of the Sudanese films in the program.",
                ],
            ],
            'al-ahly-zamalek-cairo-derby' => [
                [
                    'user' => 'mahmoud@example.com',
                    'hours_after' => 2,
                    'content' => "That late save decided the match. Derby games are always different.",
                    'replies' => [
                        [
                            'user' => 'aya@example.com',
                            'hours_after' => 1,
                            'content' => "The atmosphere was incredible, even on TV.",
                        ],
                    ],
                ],
                [
                    'user' => 'tarek@example.com',
                    'hours_after' => 4,
                    'content' => "Zamalek had chances but lacked composure in the final third.",
                ],
            ],
            'egypt-national-ai-strategy' => [
                [
                    'user' => 'hassan@example.com',
                    'hours_after' => 3,
                    'content' => "Arabic language models are a smart priority. The hard part is access to compute.",
                ],
                [
                    'user' => 'aya@example.com',
                    'hours_after' => 6,
                    'content' => "Public consultation on the ethics framework is a good sign.",
                    'replies' => [
                        [
                            'user' => 'mariam@cairotimes.com',
                            'hours_after' => 2,
                            'content' => "We will be following the consultation closely.",
                        ],
                    ],
                ],
            ],
            'fayoum-desert-lakes-weekend' => [
                [
                    'user' => 'aya@example.com',
                    'hours_after' => 5,
                    'content' => "Wadi El-Hitan is magical in winter. Please remind visitors not to leave plastic behind.",
                ],
                [
                    'user' => 'rania@example.com',
                    'hours_after' => 9,
                    'content' => "The eco-lodges sound promising. Do they employ local guides?",
                ],
            ],
            'cairo-public-spaces-matter' => [
                [
                    'user' => 'farida@example.com',
                    'hours_after' => 4,
                    'content' => "As an architect, I could not agree more. Maintenance is always the missing piece.",
                    'replies' => [
                        [
                            'user' => 'ahmed@x.com',
                            'hours_after' => 2,
                            'content' => "Exactly. A park without a maintenance budget is a photo opportunity, not infrastructure.",
                        ],
                    ],
                ],
                [
                    'user' => 'dina@example.com',
                    'hours_after' => 8,
                    'content' => "More shade and seating would make a huge difference in summer.",
                ],
            ],
            'cairo-home-cooks-koshari' => [
                [
                    'user' => 'rania@example.com',
                    'hours_after' => 5,
                    'content' => "Roasted onions are a great compromise. The stuffed pepper idea is inspired.",
                ],
                [
                    'user' => 'mahmoud@example.com',
                    'hours_after' => 7,
                    'content' => "Koshari tacos feels wrong, but I would try it.",
                ],
            ],
        ];

        foreach ($comments as $slug => $articleComments) {
            $article = Article::where('slug', $slug)->first();

            if (! $article) {
                continue;
            }

            foreach ($articleComments as $commentData) {
                $createdAt = $this->timestampAfter($article, $commentData['hours_after'] ?? 2);
                $comment = $this->createComment(
                    $article,
                    $commentData['user'],
                    $commentData['content'],
                    null,
                    $createdAt
                );

                foreach ($commentData['replies'] ?? [] as $replyData) {
                    $replyAt = $createdAt->copy()->addHours($replyData['hours_after'] ?? 1);

                    if ($replyAt->isFuture()) {
                        $replyAt = now()->subMinutes(15);
                    }

                    $this->createComment(
                        $article,
                        $replyData['user'],
                        $replyData['content'],
                        $comment->id,
                        $this->safeTimestamp($replyAt)
                    );
                }
            }
        }
    }

    /**
     * Add discussion to the scaled archive using realistic reader voices.
     */
    private function seedGeneratedComments(): void
    {
        $readers = $this->generatedReaders();

        if ($readers->isEmpty()) {
            return;
        }

        $pools = [
            'politics' => [
                'The delivery timeline is the part I want to see reported next. Announcements are easy.',
                'Any package that reaches rural households quickly deserves support. The paperwork is usually the bottleneck.',
                'Good to see parliament debating the details, but the oversight mechanism needs to be public.',
                'The funding figure sounds large until you divide it by the number of eligible families.',
                'Local councils will need real capacity to make this work on the ground.',
                'I hope the digital enrollment system is tested before launch this time.',
                'The water file is regional and technical. It needs steady diplomacy, not headlines.',
                'Would like more detail on how independent candidates are affected.',
            ],
            'business' => [
                'Exporters need predictable currency and faster customs refunds more than another incentive package.',
                'The logistics zone only works if the rail connection is finished on schedule.',
                'Small manufacturers are still paying far too much for credit.',
                "Good quarter, but one quarter is not a trend. Let's see the next two.",
                'The governance questions around the IPO program matter as much as the valuation.',
                'Shipping insurance costs are still the hidden variable in all of this.',
                'Digitizing customs is overdue. The training for brokers will decide whether it works.',
                'Would like to see how much of this investment is new money rather than a reshuffle.',
            ],
            'culture' => [
                'This is the kind of restoration that can change a whole street. Ticket prices will decide who gets to enjoy it.',
                'The documentary lineup is strong this year. I hope more of it gets distribution after the festival.',
                'Independent venues need stable licensing, not just one good season.',
                'Translation funding for small presses is a smart use of cultural money.',
                'Please keep the archives open to researchers while the restoration continues.',
                'The family saga is alive and well. Egyptian readers have always loved multigenerational stories.',
                'More coverage of Sudanese and Lebanese films would be welcome.',
                'Heritage without maintenance is just a slower form of loss.',
            ],
            'sports' => [
                'The late save changed everything. Derby matches are decided by moments like that.',
                'Zamalek had the chances but lacked composure in the final third.',
                'Squad depth will decide the title, not the November table.',
                'The young players deserve more minutes, even if it costs a few points now.',
                'Egyptian squash keeps producing champions because the academy pipeline works.',
                'Grassroots pitches are where the next generation actually learns the game.',
                'Fixture congestion is becoming a real player-safety issue.',
                'The atmosphere was incredible, even on television.',
            ],
            'technology' => [
                'Arabic-language models need open, well-annotated datasets. That is the hard part.',
                'The sandbox is a good idea if consumer protection rules are enforced from day one.',
                'Compliance costs can crush a five-person startup. Secondary rules need to be simple.',
                'Rural connectivity is infrastructure. It should not depend on one donor program.',
                'Access to compute is the bottleneck nobody wants to talk about.',
                'Data protection without enforcement is just a document.',
                'The satellite program could be valuable for agriculture and climate monitoring.',
                'Would like to see the ethics framework opened for public comment before approval.',
            ],
            'travel' => [
                'Wadi El-Hitan is magical in winter. Please remind visitors not to leave plastic behind.',
                'The eco-lodges sound promising. Do they employ local guides?',
                'A visitor cap only works if it is enforced consistently, including in high season.',
                'The ferry route could cut hours from the trip if the pricing stays reasonable.',
                "Alexandria's corniche belongs to everyone. Keep the seating free and accessible.",
                'Desert camping rules are overdue. Rescue services need funding too.',
                'Buying from local producers makes a bigger difference than another souvenir shop.',
                'Heritage tours should include the neighborhoods around the monuments, not just the sites.',
            ],
            'food-and-drink' => [
                'Roasted onions are a great compromise. The stuffed pepper idea is inspired.',
                'Koshari tacos feels wrong, but I would try it.',
                'Specialty coffee is great, but Cairo still needs affordable places to sit.',
                'The licensing scheme will only help if the fees are realistic for cart vendors.',
                'Delta olive oil can compete internationally with better packaging and certification.',
                'Farm-to-table menus are only as good as the supply chain behind them.',
                "Alexandria's seafood restaurants need help with refrigeration and licensing.",
                'Please keep the old family recipes in the coverage. That is the real story.',
            ],
            'opinion' => [
                "Maintenance is always the missing piece in Cairo's public projects.",
                'Water pricing has to protect poor farmers while still encouraging conservation.',
                'The creative economy needs copyright enforcement and affordable workspaces.',
                'Downtown cannot be restored without dealing with housing and transport.',
                'Teacher pay is the reform nobody wants to fund.',
                'Public space is infrastructure, not decoration.',
                'More shade and seating would make a huge difference in summer.',
                'Good analysis. The implementation questions are the ones that matter.',
            ],
        ];

        $replies = [
            'Agreed. Implementation is where these plans usually struggle.',
            'Exactly. The details will decide whether this works.',
            'That is a fair point, though I would like to see the data behind it.',
            'Hopefully the follow-up reporting tracks the spending.',
            'Well said. The local impact is what matters most.',
            'I see it differently, but this is a useful discussion.',
        ];

        $articles = Article::with('category')
            ->where('status', 'published')
            ->whereDoesntHave('comments')
            ->orderBy('id')
            ->get();

        foreach ($articles as $articleIndex => $article) {
            $pool = $pools[$article->category?->slug] ?? $pools['politics'];
            $commentCount = 1 + ($articleIndex % 5 === 0 ? 1 : 0);
            $created = [];

            for ($index = 0; $index < $commentCount; $index++) {
                $reader = $readers[($article->id * 5 + $index * 11) % $readers->count()];
                $content = $pool[($article->id + $index * 3) % count($pool)];
                $createdAt = $this->timestampAfter($article, 3 + ($index * 6) + ($articleIndex % 5));

                $comment = $this->createComment(
                    $article,
                    $reader->email,
                    $content,
                    null,
                    $createdAt
                );

                $created[] = [$comment, $createdAt];
            }

            if ($articleIndex % 9 === 0 && isset($created[0])) {
                [$parent, $parentAt] = $created[0];
                $replier = $readers[($article->id * 7 + 3) % $readers->count()];

                if ($replier->id !== $parent->user_id) {
                    $replyAt = $parentAt->copy()->addHours(2 + ($articleIndex % 5));

                    if ($replyAt->isFuture()) {
                        $replyAt = now()->subMinutes(10);
                    }

                    $this->createComment(
                        $article,
                        $replier->email,
                        $replies[$article->id % count($replies)],
                        $parent->id,
                        $this->safeTimestamp($replyAt)
                    );
                }
            }
        }
    }

    private function createComment(
        Article $article,
        string $email,
        string $content,
        ?int $parentId,
        \Carbon\CarbonInterface $createdAt
    ): Comment {
        $user = User::where('email', $email)->firstOrFail();

        $comment = Comment::firstOrCreate(
            [
                'article_id' => $article->id,
                'user_id' => $user->id,
                'content' => $content,
            ],
            [
                'parent_id' => $parentId,
            ]
        );

        if ($comment->wasRecentlyCreated) {
            $comment->forceFill([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ])->saveQuietly();
        }

        return $comment;
    }

    private function seedReactions(): void
    {
        $reactors = User::where('status', 'active')
            ->orderBy('id')
            ->get();

        if ($reactors->isEmpty()) {
            return;
        }

        $pools = [
            'politics' => ['like', 'like', 'love', 'wow', 'sad', 'angry'],
            'business' => ['like', 'like', 'like', 'wow', 'love'],
            'culture' => ['love', 'love', 'like', 'wow', 'laugh'],
            'sports' => ['love', 'like', 'wow', 'laugh', 'angry', 'sad'],
            'technology' => ['like', 'like', 'wow', 'love'],
            'travel' => ['love', 'love', 'like', 'wow'],
            'food-and-drink' => ['love', 'love', 'like', 'laugh'],
            'opinion' => ['like', 'love', 'angry', 'sad', 'wow'],
        ];

        $articles = Article::with('category')
            ->where('status', 'published')
            ->orderBy('id')
            ->get();

        foreach ($articles as $articleIndex => $article) {
            $pool = $pools[$article->category?->slug] ?? $pools['politics'];
            $count = 6 + ($articleIndex % 7);
            $offset = $articleIndex % $reactors->count();

            for ($index = 0; $index < $count; $index++) {
                $user = $reactors[($offset + $index) % $reactors->count()];
                $type = $pool[($articleIndex * 3 + $index) % count($pool)];
                $reactedAt = $this->timestampAfter($article, 2 + ($index * 3));

                $reaction = Reaction::firstOrCreate(
                    [
                        'article_id' => $article->id,
                        'user_id' => $user->id,
                    ],
                    [
                        'type' => $type,
                    ]
                );

                if ($reaction->wasRecentlyCreated) {
                    $reaction->forceFill([
                        'created_at' => $reactedAt,
                        'updated_at' => $reactedAt,
                    ])->saveQuietly();
                }
            }
        }
    }

    private function seedBookmarks(): void
    {
        $groups = [
            'farida@example.com' => [
                'Weekend Reads' => 'Longer pieces saved for the weekend.',
                'Travel Wishlist' => 'Places to visit next year.',
            ],
            'hassan@example.com' => [
                'Economy Watch' => 'Trade, industry and macroeconomic coverage.',
            ],
            'dina@example.com' => [
                'Culture Picks' => 'Film, literature and arts coverage.',
            ],
            'tarek@example.com' => [
                'Long Reads' => 'Analysis worth returning to.',
            ],
            'rania@example.com' => [
                'Food & Travel' => 'Recipes, restaurants and destinations.',
            ],
            'mahmoud@example.com' => [
                'Match Day' => 'Football and squash coverage.',
            ],
            'aya@example.com' => [
                'Science & Society' => 'Technology, climate and public policy.',
            ],
        ];

        $groupIds = [];

        foreach ($groups as $email => $userGroups) {
            $user = User::where('email', $email)->firstOrFail();

            foreach ($userGroups as $name => $description) {
                $group = BookmarkGroup::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'name' => $name,
                    ],
                    ['description' => $description]
                );

                $groupIds[$email][$name] = $group->id;
            }
        }

        $bookmarks = [
            ['email' => 'farida@example.com', 'slug' => 'fayoum-desert-lakes-weekend', 'group' => 'Travel Wishlist'],
            ['email' => 'farida@example.com', 'slug' => 'cairo-public-spaces-matter', 'group' => 'Weekend Reads'],
            ['email' => 'farida@example.com', 'slug' => 'cairo-specialty-coffee-wave', 'group' => 'Weekend Reads'],
            ['email' => 'hassan@example.com', 'slug' => 'egypt-non-oil-exports-record', 'group' => 'Economy Watch'],
            ['email' => 'hassan@example.com', 'slug' => 'suez-canal-revenue-rebounds', 'group' => 'Economy Watch'],
            ['email' => 'hassan@example.com', 'slug' => 'egypt-national-ai-strategy', 'group' => 'Economy Watch'],
            ['email' => 'dina@example.com', 'slug' => 'downtown-cairo-cinemas-return', 'group' => 'Culture Picks'],
            ['email' => 'dina@example.com', 'slug' => 'cairo-film-festival-new-arab-voices', 'group' => 'Culture Picks'],
            ['email' => 'dina@example.com', 'slug' => 'egyptian-novelists-family-saga', 'group' => 'Culture Picks'],
            ['email' => 'tarek@example.com', 'slug' => 'cairo-gaza-reconstruction-talks', 'group' => 'Long Reads'],
            ['email' => 'tarek@example.com', 'slug' => 'nile-water-security', 'group' => 'Long Reads'],
            ['email' => 'rania@example.com', 'slug' => 'cairo-home-cooks-koshari', 'group' => 'Food & Travel'],
            ['email' => 'rania@example.com', 'slug' => 'siwa-sustainable-tourism-season', 'group' => 'Food & Travel'],
            ['email' => 'rania@example.com', 'slug' => 'cairo-specialty-coffee-wave', 'group' => 'Food & Travel'],
            ['email' => 'mahmoud@example.com', 'slug' => 'al-ahly-zamalek-cairo-derby', 'group' => 'Match Day'],
            ['email' => 'mahmoud@example.com', 'slug' => 'egypt-national-team-world-cup-qualifiers', 'group' => 'Match Day'],
            ['email' => 'mahmoud@example.com', 'slug' => 'egyptian-squash-world-championship', 'group' => 'Match Day'],
            ['email' => 'aya@example.com', 'slug' => 'water-sensors-delta-farmers', 'group' => 'Science & Society'],
            ['email' => 'aya@example.com', 'slug' => 'egypt-national-ai-strategy', 'group' => 'Science & Society'],
        ];

        foreach ($bookmarks as $data) {
            $user = User::where('email', $data['email'])->firstOrFail();
            $article = Article::where('slug', $data['slug'])->firstOrFail();

            Bookmark::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'article_id' => $article->id,
                ],
                [
                    'bookmark_group_id' => $groupIds[$data['email']][$data['group']] ?? null,
                ]
            );
        }

        $this->seedGeneratedBookmarks();
    }

    /**
     * Give the scaled reader base saved articles and personal collections.
     */
    private function seedGeneratedBookmarks(): void
    {
        $readers = $this->generatedReaders();
        $articles = Article::where('status', 'published')->orderBy('id')->get();

        if ($readers->isEmpty() || $articles->isEmpty()) {
            return;
        }

        $groupOptions = [
            ['name' => 'Weekend Reading', 'description' => 'Longer pieces saved for the weekend.'],
            ['name' => 'Cairo Culture', 'description' => 'Film, literature and arts coverage.'],
            ['name' => 'Economy Watch', 'description' => 'Markets, trade and macroeconomic coverage.'],
            ['name' => 'Match Day', 'description' => 'Football, squash and national team coverage.'],
            ['name' => 'Travel Notes', 'description' => 'Destinations and trip ideas across Egypt.'],
            ['name' => 'Tech & Science', 'description' => 'Startups, AI, climate and research.'],
            ['name' => 'Food & Drink', 'description' => 'Recipes, restaurants and food culture.'],
            ['name' => 'Long Reads', 'description' => 'Analysis worth returning to.'],
            ['name' => 'Politics Daily', 'description' => 'Government, parliament and policy.'],
            ['name' => 'Design & Cities', 'description' => 'Architecture, public space and urbanism.'],
        ];

        foreach ($readers as $index => $reader) {
            $group = null;

            if ($index < 72) {
                $option = $groupOptions[$index % count($groupOptions)];

                $group = BookmarkGroup::firstOrCreate(
                    [
                        'user_id' => $reader->id,
                        'name' => $option['name'],
                    ],
                    ['description' => $option['description']]
                );
            }

            $count = 1 + ($index % 3 === 0 ? 1 : 0);

            for ($slot = 0; $slot < $count; $slot++) {
                $article = $articles[($index * 13 + $slot * 41) % $articles->count()];

                Bookmark::firstOrCreate(
                    [
                        'user_id' => $reader->id,
                        'article_id' => $article->id,
                    ],
                    [
                        'bookmark_group_id' => $group?->id,
                    ]
                );
            }
        }
    }

    private function seedFollows(): void
    {
        $follows = [
            'farida@example.com' => ['salma@cairotimes.com', 'layla@cairotimes.com', 'karim@cairotimes.com'],
            'hassan@example.com' => ['omar@cairotimes.com', 'mariam@cairotimes.com'],
            'dina@example.com' => ['layla@cairotimes.com', 'nour@cairotimes.com'],
            'tarek@example.com' => ['salma@cairotimes.com', 'omar@cairotimes.com'],
            'rania@example.com' => ['karim@cairotimes.com', 'layla@cairotimes.com'],
            'mahmoud@example.com' => ['youssef@cairotimes.com', 'ahmed@x.com'],
            'aya@example.com' => ['mariam@cairotimes.com', 'salma@cairotimes.com'],
            'layla@cairotimes.com' => ['karim@cairotimes.com'],
            'omar@cairotimes.com' => ['salma@cairotimes.com'],
            'mariam@cairotimes.com' => ['aya@example.com'],
        ];

        foreach ($follows as $followerEmail => $followingEmails) {
            $follower = User::where('email', $followerEmail)->firstOrFail();

            foreach ($followingEmails as $followingEmail) {
                $following = User::where('email', $followingEmail)->firstOrFail();

                if ($follower->id === $following->id) {
                    continue;
                }

                Follow::firstOrCreate([
                    'follower_id' => $follower->id,
                    'following_id' => $following->id,
                ]);
            }
        }

        $this->seedGeneratedFollows();
    }

    /**
     * Build a believable following graph around the newsroom.
     */
    private function seedGeneratedFollows(): void
    {
        $readers = $this->generatedReaders();

        $writers = User::where('status', 'active')
            ->where(function ($query) {
                $query->where('email', 'like', '%@cairotimes.com')
                    ->orWhere('email', 'ahmed@x.com');
            })
            ->orderBy('id')
            ->get();

        if ($readers->isEmpty() || $writers->isEmpty()) {
            return;
        }

        foreach ($readers as $index => $reader) {
            $count = 1 + ($index % 3 === 0 ? 1 : 0);

            for ($slot = 0; $slot < $count; $slot++) {
                $writer = $writers[($index * 5 + $slot * 7) % $writers->count()];

                if ($reader->id === $writer->id) {
                    continue;
                }

                Follow::firstOrCreate([
                    'follower_id' => $reader->id,
                    'following_id' => $writer->id,
                ]);
            }
        }
    }

    /**
     * @return \Illuminate\Support\Collection<int, User>
     */
    private function generatedReaders()
    {
        return User::where('email', 'like', '%.%@example.com')
            ->where('status', 'active')
            ->orderBy('id')
            ->get();
    }

    private function timestampAfter(Article $article, int $hours): \Carbon\CarbonInterface
    {
        $timestamp = $article->created_at->copy()->addHours($hours);

        return $this->safeTimestamp($timestamp->isFuture() ? now()->subMinutes(15) : $timestamp);
    }

    /**
     * MySQL TIMESTAMP columns reject wall-clock times inside a DST spring-forward gap.
     * Engagement times are never meaningful to the minute, so move the midnight hour on.
     */
    private function safeTimestamp(\Carbon\CarbonInterface $timestamp): \Carbon\CarbonInterface
    {
        if ((int) $timestamp->format('G') === 0) {
            return $timestamp->copy()->addHour();
        }

        return $timestamp;
    }
}
