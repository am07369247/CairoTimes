<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'egypt-greece-maritime-cooperation',
                'title' => 'Egypt and Greece Strengthen Maritime Cooperation in Eastern Mediterranean',
                'author' => 'salma@cairotimes.com',
                'category' => 'politics',
                'tags' => ['egypt', 'mediterranean', 'diplomacy'],
                'status' => 'published',
                'days_ago' => 1,
                'content' => [
                    "Egypt and Greece signed a new memorandum of understanding on maritime cooperation this week, expanding joint exercises and coast guard coordination in the eastern Mediterranean.",
                    "The agreement, announced after talks in Athens, covers search-and-rescue operations, environmental protection and the exchange of naval cadets. Officials described it as a practical step rather than a response to any single incident.",
                    "Analysts say Cairo and Athens have steadily deepened defense and energy ties over the past decade, with both governments emphasizing stability in a region shaped by shipping lanes, gas fields and migration routes.",
                    "The foreign ministry said technical teams will meet again in Cairo in January to set a timetable for the first joint patrols.",
                ],
            ],
            [
                'slug' => 'parliament-social-protection-package',
                'title' => 'Parliament Approves New Social Protection Package Ahead of Winter',
                'author' => 'salma@cairotimes.com',
                'category' => 'politics',
                'tags' => ['egypt', 'parliament', 'social-policy', 'economy'],
                'status' => 'published',
                'days_ago' => 3,
                'content' => [
                    "Parliament approved a new social protection package on Tuesday that expands cash transfers for low-income families and adds funding for school meals and winter fuel allowances.",
                    "The package, which passed with a large majority, is expected to cost about EGP 42 billion over the next fiscal year. Officials said it targets households already enrolled in the Takaful and Karama programs, with new criteria for families caring for people with disabilities.",
                    "Opposition members welcomed the additional support but questioned how quickly the payments would reach rural governorates. The government said a digitized enrollment system will shorten waiting times and reduce duplication.",
                    "The law now goes to the president for ratification. Beneficiaries are expected to see the first adjusted payments before the end of January.",
                ],
            ],
            [
                'slug' => 'cairo-gaza-reconstruction-talks',
                'title' => 'Cairo Hosts Regional Talks on Gaza Reconstruction',
                'author' => 'salma@cairotimes.com',
                'category' => 'politics',
                'tags' => ['cairo', 'gaza', 'reconstruction', 'diplomacy'],
                'status' => 'published',
                'days_ago' => 5,
                'content' => [
                    "Cairo hosted a new round of regional talks this week on rebuilding Gaza, bringing together diplomats, development banks and Palestinian representatives to discuss a phased reconstruction plan.",
                    "The discussions focused on financing, border crossings and the restoration of water and electricity networks. Egyptian officials stressed that any plan must preserve the rights of Palestinians and be linked to a durable ceasefire.",
                    "Delegations described the talks as technical but constructive. Several countries signaled they would support a joint fund, while international lenders asked for clearer oversight and procurement rules.",
                    "A follow-up meeting is expected in Cairo later this month. No final funding figure has been announced.",
                ],
            ],
            [
                'slug' => 'egypt-local-elections-what-to-watch',
                'title' => 'Egypt’s Local Elections: What to Watch',
                'author' => 'nour@cairotimes.com',
                'category' => 'politics',
                'tags' => ['egypt', 'parliament', 'cairo'],
                'status' => 'draft',
                'days_ago' => 1,
                'content' => [
                    "Egypt is preparing for a new round of local elections, with candidates beginning to register across governorates. The vote is expected to reshape municipal councils that have had limited renewal in recent years.",
                    "This explainer looks at the timeline, the rules for independent candidates and the issues likely to dominate local campaigns, from waste collection to public transport.",
                    "It will be updated as the election commission releases the final candidate lists.",
                ],
            ],
            [
                'slug' => 'egypt-non-oil-exports-record',
                'title' => 'Egypt’s Non-Oil Exports Hit Record High as Pound Stabilizes',
                'author' => 'omar@cairotimes.com',
                'category' => 'business',
                'tags' => ['egypt', 'economy', 'exports'],
                'status' => 'published',
                'days_ago' => 2,
                'content' => [
                    "Egypt's non-oil exports reached a record high last quarter, driven by stronger demand for ready-made garments, packaged food and petrochemicals, according to figures released by the trade ministry.",
                    "Exporters said a more stable pound and new shipping routes helped them win orders in Europe and the Gulf. The furniture and construction materials sectors also posted double-digit growth.",
                    "Economists cautioned that the headline number masks pressure on smaller manufacturers, many of whom still face high financing costs and delayed customs refunds.",
                    "The ministry said it will expand export subsidy programs next year and simplify paperwork for first-time exporters.",
                ],
            ],
            [
                'slug' => 'suez-canal-revenue-rebounds',
                'title' => 'Suez Canal Revenue Rebounds Despite Red Sea Shipping Disruption',
                'author' => 'omar@cairotimes.com',
                'category' => 'business',
                'tags' => ['suez-canal', 'shipping', 'economy', 'egypt'],
                'status' => 'published',
                'days_ago' => 4,
                'content' => [
                    "Revenue from the Suez Canal rebounded in November as shipping traffic recovered from months of disruption in the Red Sea, the canal authority said.",
                    "Transit fees rose compared with the previous month, though they remain below the record levels of two years ago. The authority attributed the improvement to new discounts for bulk carriers and a slight easing of insurance costs.",
                    "Shipping analysts said the recovery is fragile. Many container lines are still routing some services around the Cape of Good Hope, adding time and fuel costs to global trade.",
                    "Cairo is betting that the canal's upgrade projects and a new logistics zone will keep Egypt competitive as regional competition intensifies.",
                ],
            ],
            [
                'slug' => 'cairo-startups-venture-capital',
                'title' => 'Cairo Startups Draw Fresh Venture Capital in Fintech and Logistics',
                'author' => 'omar@cairotimes.com',
                'category' => 'business',
                'tags' => ['cairo', 'startups', 'fintech', 'economy'],
                'status' => 'published',
                'days_ago' => 6,
                'content' => [
                    "Cairo-based startups raised more venture capital in the past quarter than in any period this year, led by deals in fintech, logistics and health technology.",
                    "Investors said the funding reflects growing confidence in founders who have adapted to a tighter market by focusing on revenue and regional expansion. Two companies closed Series A rounds, while several smaller startups secured bridge financing.",
                    "The fintech sector remains the biggest draw, particularly for products serving small businesses and consumers without bank accounts.",
                    "Founders say access to talent and clearer regulation are now bigger constraints than capital. The government has promised a new startup law, but details are still being finalized.",
                ],
            ],
            [
                'slug' => 'egypt-sovereign-fund-strategy',
                'title' => 'Inside Egypt’s New Sovereign Fund Strategy',
                'author' => 'omar@cairotimes.com',
                'category' => 'business',
                'tags' => ['egypt', 'economy'],
                'status' => 'draft',
                'days_ago' => 2,
                'content' => [
                    "Egypt's sovereign fund is preparing a new strategy focused on unused state land, industrial zones and minority stakes in state-owned companies.",
                    "The draft plan would give the fund more flexibility to partner with private investors and to reinvest proceeds from asset sales. Officials say the goal is to attract long-term capital rather than sell assets quickly.",
                    "The strategy still needs cabinet approval.",
                ],
            ],
            [
                'slug' => 'downtown-cairo-cinemas-return',
                'title' => 'Downtown Cairo’s Historic Cinemas Return to the Spotlight',
                'author' => 'layla@cairotimes.com',
                'category' => 'culture',
                'tags' => ['cairo', 'film', 'heritage', 'arts'],
                'status' => 'published',
                'days_ago' => 2,
                'content' => [
                    "Three historic cinemas in downtown Cairo are reopening after years of restoration, part of a broader effort to revive the city's cultural district.",
                    "The cinemas will screen a mix of classic Egyptian films, independent productions and regional premieres. Developers say the restoration preserved the original facades while upgrading projection and sound systems.",
                    "Residents and film historians welcomed the move but warned that rising rents could push out the small businesses that give the area its character.",
                    "A weekend program of open-air screenings and talks will mark the reopening.",
                ],
            ],
            [
                'slug' => 'cairo-film-festival-new-arab-voices',
                'title' => 'Cairo International Film Festival Opens with Focus on New Arab Voices',
                'author' => 'layla@cairotimes.com',
                'category' => 'culture',
                'tags' => ['cairo', 'film', 'arts'],
                'status' => 'published',
                'days_ago' => 7,
                'content' => [
                    "The Cairo International Film Festival opened this week with a slate that puts first- and second-time Arab directors at the center of the program.",
                    "Organizers said the festival received a record number of submissions, with strong representation from Sudan, Lebanon, Morocco and the Gulf. A new section focuses on documentaries shot during periods of conflict and displacement.",
                    "Industry panels will discuss financing, distribution and the challenges facing independent cinemas.",
                    "The festival runs for ten days and closes with an awards ceremony at the Cairo Opera House.",
                ],
            ],
            [
                'slug' => 'egyptian-novelists-family-saga',
                'title' => 'A New Generation of Egyptian Novelists Redefines the Family Saga',
                'author' => 'layla@cairotimes.com',
                'category' => 'culture',
                'tags' => ['literature', 'arts', 'cairo'],
                'status' => 'published',
                'days_ago' => 9,
                'content' => [
                    "A new generation of Egyptian novelists is returning to the family saga, using multi-generational stories to explore class, migration and memory.",
                    "Their books move between Cairo apartments, Delta villages and Gulf cities, and often blend oral history with experimental forms. Critics describe the trend as a response to years of political upheaval and rapid social change.",
                    "Publishers say readers are responding. Several of the novels have gone into multiple printings and have been picked up for translation.",
                    "The latest titles will be discussed at a panel at the Cairo Book Fair next month.",
                ],
            ],
            [
                'slug' => 'baron-palace-restoration-final-phase',
                'title' => 'Baron Palace Restoration Enters Its Final Phase',
                'author' => 'layla@cairotimes.com',
                'category' => 'culture',
                'tags' => ['cairo', 'heritage', 'arts'],
                'status' => 'draft',
                'days_ago' => 3,
                'content' => [
                    "The restoration of the Baron Palace in Heliopolis is entering its final phase, with workers completing interior details and landscaping around the landmark.",
                    "The palace, built in the early twentieth century, will open as a museum and cultural venue. Officials say the project respects the original architecture while adding accessible entrances and climate control.",
                    "A date for the opening has not been announced.",
                ],
            ],
            [
                'slug' => 'al-ahly-zamalek-cairo-derby',
                'title' => 'Al Ahly Edge Past Zamalek in Tense Cairo Derby',
                'author' => 'youssef@cairotimes.com',
                'category' => 'sports',
                'tags' => ['al-ahly', 'zamalek', 'football', 'cairo'],
                'status' => 'published',
                'days_ago' => 1,
                'content' => [
                    "Al Ahly edged Zamalek 2-1 in a tense Cairo derby on Sunday, extending their lead at the top of the Egyptian Premier League.",
                    "The match turned on a second-half header from a corner and a late save from Al Ahly's goalkeeper. Zamalek equalized early in the second half through a counterattack but could not find a second goal despite pressure in the final minutes.",
                    "Both coaches described the atmosphere as exceptional, with a capacity crowd at Cairo International Stadium.",
                    "The result leaves Al Ahly four points clear with a game in hand.",
                ],
            ],
            [
                'slug' => 'egypt-national-team-world-cup-qualifiers',
                'title' => 'Egypt’s National Team Prepares for World Cup Qualifiers with New Squad',
                'author' => 'youssef@cairotimes.com',
                'category' => 'sports',
                'tags' => ['national-team', 'football', 'egypt'],
                'status' => 'published',
                'days_ago' => 5,
                'content' => [
                    "Egypt's national team has begun a training camp in Cairo ahead of two crucial World Cup qualifiers, with coach Hossam Hassan introducing several new faces.",
                    "The squad includes three players from the domestic league and two Europe-based midfielders returning from injury. Hassan said the team will focus on set pieces and quick transitions.",
                    "Egypt needs four points from its next two matches to stay in control of its qualifying group.",
                    "The first match will be played in Cairo, followed by an away game in North Africa.",
                ],
            ],
            [
                'slug' => 'egyptian-squash-world-championship',
                'title' => 'Egyptian Squash Stars Dominate World Championship in Cairo',
                'author' => 'youssef@cairotimes.com',
                'category' => 'sports',
                'tags' => ['squash', 'cairo', 'egypt'],
                'status' => 'published',
                'days_ago' => 8,
                'content' => [
                    "Egyptian players dominated the World Squash Championship in Cairo, filling three of the four semifinal places in the men's draw and winning the women's title.",
                    "The final was a five-game thriller that lasted more than an hour, with the crowd at the new squash complex in the New Administrative Capital playing a vocal role.",
                    "Officials said the tournament drew record attendance and broadcast audiences. Egypt has now produced world champions in both draws for several years running.",
                    "The next stop on the professional tour is in Doha.",
                ],
            ],
            [
                'slug' => 'egypt-national-ai-strategy',
                'title' => 'Egypt Launches National AI Strategy with Focus on Arabic Language Models',
                'author' => 'mariam@cairotimes.com',
                'category' => 'technology',
                'tags' => ['artificial-intelligence', 'technology', 'egypt', 'cairo'],
                'status' => 'published',
                'days_ago' => 2,
                'content' => [
                    "Egypt has launched a national artificial intelligence strategy that prioritizes Arabic-language models, public-sector adoption and training for young researchers.",
                    "The plan includes funding for a new AI research center in Cairo, partnerships with universities and a sandbox for startups working on health, agriculture and education.",
                    "Officials said the strategy is designed to attract investment while setting guardrails for privacy and data protection. A draft ethics framework will be published for public consultation.",
                    "Experts welcomed the focus on Arabic but said implementation will depend on reliable data, computing capacity and clearer procurement rules.",
                ],
            ],
            [
                'slug' => 'cairo-fintech-digital-wallets',
                'title' => 'Cairo’s Fintech Sector Bets on Digital Wallets for the Unbanked',
                'author' => 'mariam@cairotimes.com',
                'category' => 'technology',
                'tags' => ['cairo', 'fintech', 'startups', 'technology'],
                'status' => 'published',
                'days_ago' => 6,
                'content' => [
                    "Cairo's fintech companies are racing to sign up customers who have never had a bank account, using digital wallets, agent networks and simplified identity checks.",
                    "The Central Bank of Egypt has expanded licenses for non-bank payment providers, and several startups now serve millions of users. Merchants say the lower cost of accepting digital payments is a major draw.",
                    "Challenges remain, including fraud, limited digital literacy and uneven mobile coverage in rural areas.",
                    "Regulators say they will publish new rules on interoperability next year, a step that could make it easier for users to move money between platforms.",
                ],
            ],
            [
                'slug' => 'water-sensors-delta-farmers',
                'title' => 'Egyptian Engineers Build Low-Cost Water Sensors for Delta Farmers',
                'author' => 'mariam@cairotimes.com',
                'category' => 'technology',
                'tags' => ['agriculture', 'water', 'climate', 'technology', 'nile'],
                'status' => 'published',
                'days_ago' => 10,
                'content' => [
                    "A group of Egyptian engineers has developed low-cost sensors that help Delta farmers monitor soil moisture and salinity in real time.",
                    "The devices, assembled from locally available components, send alerts to a simple mobile app and can be powered by a small solar panel. In field trials, farmers reduced water use by up to 20 percent without lowering yields.",
                    "The team is working with agricultural cooperatives to manufacture the sensors at scale and train technicians to maintain them.",
                    "Water scarcity and rising salinity are growing concerns in the Delta, where millions of farmers depend on increasingly stretched irrigation networks.",
                ],
            ],
            [
                'slug' => 'egypt-space-agency-budget',
                'title' => 'A First Look at Egypt’s New Space Agency Budget',
                'author' => 'mariam@cairotimes.com',
                'category' => 'technology',
                'tags' => ['space', 'technology', 'egypt'],
                'status' => 'draft',
                'days_ago' => 1,
                'content' => [
                    "Egypt's space agency is seeking a larger budget to expand its satellite program and train a new generation of engineers.",
                    "The draft plan includes funding for remote-sensing satellites, a ground station upgrade and scholarships for students in aerospace engineering.",
                    "The proposal is under review by the finance ministry.",
                ],
            ],
            [
                'slug' => 'fayoum-desert-lakes-weekend',
                'title' => 'Beyond the Pyramids: A Weekend in Fayoum’s Desert Lakes',
                'author' => 'karim@cairotimes.com',
                'category' => 'travel',
                'tags' => ['fayoum', 'travel', 'tourism', 'egypt'],
                'status' => 'published',
                'days_ago' => 4,
                'content' => [
                    "Fayoum's desert lakes offer a quiet alternative to the crowded Red Sea coast, with sand dunes, palm groves and freshwater springs less than two hours from Cairo.",
                    "Visitors can camp near the lakes, cycle through villages or take a jeep tour to the UNESCO-listed Wadi El-Hitan, where fossilized whales are embedded in the desert.",
                    "Local guides say the area is best visited in winter, when temperatures are mild and migratory birds fill the wetlands.",
                    "New eco-lodges are opening, but residents are urging visitors to respect fragile sites and to buy from local producers.",
                ],
            ],
            [
                'slug' => 'alexandria-corniche-revival',
                'title' => 'Alexandria’s Corniche Gets a New Lease on Life',
                'author' => 'karim@cairotimes.com',
                'category' => 'travel',
                'tags' => ['alexandria', 'travel', 'tourism', 'heritage'],
                'status' => 'published',
                'days_ago' => 8,
                'content' => [
                    "Alexandria's corniche is getting a new lease on life, with a waterfront redesign that adds pedestrian paths, cycling lanes and public seating.",
                    "The project, which stretches along several kilometers of the Mediterranean coast, is part of a wider effort to improve public spaces in the city. Officials say the design protects the corniche from winter storms while keeping access to the sea.",
                    "Residents have welcomed the changes but worry about rising property prices and the loss of informal vendors who have worked along the waterfront for decades.",
                    "The first phase opened this month; the remaining sections are due next year.",
                ],
            ],
            [
                'slug' => 'siwa-sustainable-tourism-season',
                'title' => 'Siwa Oasis Prepares for a Sustainable Tourism Season',
                'author' => 'karim@cairotimes.com',
                'category' => 'travel',
                'tags' => ['siwa', 'travel', 'tourism', 'climate'],
                'status' => 'published',
                'days_ago' => 12,
                'content' => [
                    "Siwa Oasis is preparing for a tourism season that officials hope will be more sustainable than previous booms, with new limits on desert excursions and a push for community-run guesthouses.",
                    "The oasis, known for its salt lakes, palm groves and ancient Oracle of Amun, has seen visitor numbers rise sharply in recent years. Local leaders say unregulated tours have damaged fragile sites and strained water supplies.",
                    "A new visitor center will provide guides with training on conservation and safety, while a pilot program will monitor the impact of off-road vehicles.",
                    "Tour operators say the rules are welcome, provided they are enforced consistently.",
                ],
            ],
            [
                'slug' => 'cairo-specialty-coffee-wave',
                'title' => 'The New Wave of Egyptian Specialty Coffee Shops',
                'author' => 'karim@cairotimes.com',
                'category' => 'food-and-drink',
                'tags' => ['cairo', 'coffee', 'food'],
                'status' => 'published',
                'days_ago' => 3,
                'content' => [
                    "A new wave of specialty coffee shops is changing Cairo's cafe culture, with local roasters experimenting with Ethiopian, Colombian and Yemeni beans.",
                    "The shops cater to a young clientele that is willing to pay more for single-origin coffee, pour-over methods and design-forward spaces. Several roasters now supply restaurants and hotels, and a few have begun exporting.",
                    "Owners say the biggest challenge is consistency, from sourcing to staff training, in a market where dairy and sugar have long dominated.",
                    "The next step, several say, is educating customers without making coffee feel exclusive.",
                ],
            ],
            [
                'slug' => 'cairo-home-cooks-koshari',
                'title' => 'How Cairo’s Home Cooks Are Reinventing Koshari',
                'author' => 'karim@cairotimes.com',
                'category' => 'food-and-drink',
                'tags' => ['food', 'koshari', 'cairo'],
                'status' => 'published',
                'days_ago' => 11,
                'content' => [
                    "Cairo's home cooks are reinventing koshari, the city's beloved mix of rice, lentils, pasta and tomato sauce, with new toppings and lighter versions.",
                    "Some are replacing fried onions with oven-roasted ones, adding roasted vegetables or using brown rice. Others are turning koshari into a base for fusion dishes, from tacos to stuffed peppers.",
                    "Traditional restaurants remain skeptical, but home chefs say the variations are a way to keep the dish affordable and relevant.",
                    "Food historians point out that koshari has always evolved, shaped by migration and local ingredients.",
                ],
            ],
            [
                'slug' => 'cairo-public-spaces-matter',
                'title' => 'Why Cairo’s Public Spaces Matter More Than Ever',
                'author' => 'ahmed@x.com',
                'category' => 'opinion',
                'tags' => ['cairo', 'public-spaces', 'urbanism', 'opinion'],
                'status' => 'published',
                'days_ago' => 2,
                'content' => [
                    "Cairo's public spaces are often treated as leftover land, but they are essential infrastructure for a city of more than 20 million people.",
                    "Parks, squares and waterfronts give residents a place to breathe, exercise and meet neighbors. They also support small businesses and reduce pressure on overcrowded housing.",
                    "The city has made progress in recent years, from the corniche in Alexandria to new parks in the New Administrative Capital. But too many projects prioritize spectacle over maintenance and access.",
                    "A better approach would start with the neighborhoods that have the least green space, involve residents in design and fund upkeep from the beginning. Public space is not a luxury; it is part of what makes a city livable.",
                ],
            ],
            [
                'slug' => 'investing-egypt-creative-economy',
                'title' => 'The Case for Investing in Egypt’s Creative Economy',
                'author' => 'nour@cairotimes.com',
                'category' => 'opinion',
                'tags' => ['egypt', 'creative-economy', 'economy', 'opinion'],
                'status' => 'published',
                'days_ago' => 6,
                'content' => [
                    "Egypt's creative economy, from film and music to design and publishing, is one of its most underrated sources of growth.",
                    "The sector employs young people, exports culture and attracts tourists, yet it receives a small share of public investment. Creatives often face high costs, unreliable payments and limited access to finance.",
                    "A serious strategy would combine tax incentives with affordable workspaces, stronger copyright enforcement and export support for small studios. It would also treat cultural education as an investment, not an expense.",
                    "The payoff would not be limited to the creative sector. A vibrant cultural scene makes cities more attractive, helps retain talent and builds soft power that no advertising campaign can buy.",
                ],
            ],
            [
                'slug' => 'nile-water-security',
                'title' => 'What the Nile Teaches Us About Water Security',
                'author' => 'salma@cairotimes.com',
                'category' => 'opinion',
                'tags' => ['nile', 'water', 'climate', 'opinion'],
                'status' => 'published',
                'days_ago' => 14,
                'content' => [
                    "The Nile has shaped Egypt for millennia, but the country's water security can no longer be taken for granted.",
                    "Population growth, climate change and upstream dam projects are putting pressure on a river that supplies most of Egypt's freshwater. The response cannot be limited to diplomacy.",
                    "Egypt needs to invest in efficient irrigation, reuse wastewater, repair leaking networks and price water in a way that encourages conservation without hurting poor farmers. It also needs better data on how much water is used and where.",
                    "None of this is easy, and none of it can wait. The Nile is not just a symbol; it is the basis of the country's food and water security.",
                ],
            ],
            [
                'slug' => 'egypt-tourism-2025-retrospective',
                'title' => 'Egypt’s Tourism Sector Looks Back on a Strong Year',
                'author' => 'karim@cairotimes.com',
                'category' => 'travel',
                'tags' => ['egypt', 'tourism', 'travel'],
                'status' => 'archived',
                'days_ago' => 45,
                'content' => [
                    "Egypt's tourism sector recovered strongly this year, with record arrivals and new hotel openings in Cairo, Luxor and the Red Sea.",
                    "The year also exposed strains, from overcrowding at major sites to uneven benefits for local communities. This retrospective looks at the numbers behind the recovery and the challenges ahead.",
                    "It is archived for reference.",
                ],
            ],
        ];

        foreach ($articles as $index => $data) {
            $author = User::where('email', $data['author'])->firstOrFail();
            $category = Category::where('slug', $data['category'])->firstOrFail();

            $createdAt = now()
                ->subDays($data['days_ago'])
                ->setTime(8 + ($index % 9), ($index * 7) % 60, 0);

            $article = Article::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'user_id' => $author->id,
                    'category_id' => $category->id,
                    'title' => $data['title'],
                    'content' => implode("\n\n", $data['content']),
                    'status' => $data['status'],
                ]
            );

            $article->forceFill([
                'created_at' => $createdAt,
                'updated_at' => $createdAt->copy()->addMinutes(30),
            ])->saveQuietly();

            $tagIds = collect($data['tags'])
                ->map(fn (string $slug) => Tag::where('slug', $slug)->firstOrFail()->id)
                ->all();

            $article->tags()->sync($tagIds);
        }

        $this->seedGeneratedArticles();
    }

    /**
     * Generate realistic articles across every section to scale the archive.
     */
    private function seedGeneratedArticles(int $target = 252): void
    {
        $profiles = $this->generatedProfiles();

        $authorMap = [
            'politics' => ['salma@cairotimes.com', 'nour@cairotimes.com', 'mostafa@cairotimes.com', 'hana@cairotimes.com'],
            'business' => ['omar@cairotimes.com', 'heba@cairotimes.com', 'ziad@cairotimes.com'],
            'culture' => ['layla@cairotimes.com', 'nada@cairotimes.com', 'yara@cairotimes.com'],
            'sports' => ['youssef@cairotimes.com', 'ahmed.sabry@cairotimes.com', 'kareem@cairotimes.com'],
            'technology' => ['mariam@cairotimes.com', 'rana@cairotimes.com', 'menna@cairotimes.com'],
            'travel' => ['karim@cairotimes.com', 'tawfik@cairotimes.com'],
            'food-and-drink' => ['karim@cairotimes.com', 'salma.younis@cairotimes.com'],
            'opinion' => ['ahmed@x.com', 'nour@cairotimes.com', 'ali@cairotimes.com', 'layla@cairotimes.com'],
        ];

        $authors = User::whereIn('email', collect($authorMap)->flatten()->unique())
            ->get()
            ->keyBy('email');

        $tags = Tag::pluck('id', 'slug');
        $categories = Category::whereIn('slug', array_keys($profiles))->get()->keyBy('slug');

        $slugs = array_keys($profiles);
        $perCategory = intdiv($target, count($slugs));
        $remainder = $target % count($slugs);
        $position = 0;

        foreach ($slugs as $categoryIndex => $categorySlug) {
            $category = $categories->get($categorySlug);

            if (! $category) {
                continue;
            }

            $profile = $profiles[$categorySlug];
            $count = $perCategory + ($categoryIndex < $remainder ? 1 : 0);

            for ($n = 0; $n < $count; $n++) {
                $subjectIndex = intdiv($n, 6) % count($profile['subjects']);
                $subject = $profile['subjects'][$subjectIndex];
                $place = $profile['places'][($n * 2 + $categoryIndex) % count($profile['places'])];

                $title = match ($n % 6) {
                    0 => ucfirst($subject).': What Changes for '.$place,
                    1 => 'Inside '.$subject.' in '.$place,
                    2 => 'Officials in '.$place.' push ahead with '.$subject,
                    3 => 'The debate over '.$subject.' in '.$place,
                    4 => 'How '.$subject.' is reshaping '.$place,
                    5 => ucfirst($subject).' draws attention in '.$place,
                };

                $benefit = $profile['benefits'][$subjectIndex];
                $risk = $profile['risks'][$subjectIndex];
                $focus = $profile['focuses'][$subjectIndex];
                $figure = $profile['figures'][($n + $categoryIndex) % count($profile['figures'])];
                $role = $profile['roles'][($n * 2 + $categoryIndex) % count($profile['roles'])];

                $lead = match ($n % 3) {
                    0 => ucfirst($subject).' is under the spotlight in '.$place.' this month, as officials, businesses and residents weigh what it will mean for daily life.',
                    1 => 'In '.$place.', '.$subject.' has moved to the center of a debate about cost, timing and public benefit.',
                    2 => ucfirst($subject).' is drawing attention in '.$place.', where officials and residents are weighing what comes next.',
                };

                $quote = match ($n % 3) {
                    0 => '"We have heard promises before," said one longtime resident. "What matters is whether the work actually reaches our street and whether it lasts."',
                    1 => '"The idea is good, but the timeline is always optimistic," said a shop owner nearby. "Give people a clear schedule and they will plan around it."',
                    2 => '"I want to see the budget and the maintenance plan," said a local teacher. "That is usually where these projects lose momentum."',
                };

                $closing = match ($n % 3) {
                    0 => 'Officials say more details will be published before the end of the quarter. CairoTimes will continue to follow the story as the debate moves from proposals to decisions.',
                    1 => 'A follow-up meeting is expected next month, and the first progress report is due in the spring. CairoTimes will keep tracking the commitments made this week.',
                    2 => 'For now, residents say they are watching closely. "Show us the work, not just the announcement," one said.',
                };

                $content = [
                    $lead,
                    'Supporters say it could '.$benefit.'. Critics warn that '.$risk.', particularly in areas where public services are already under strain.',
                    'At a briefing in '.$place.', '.$role.' said the next steps should focus on '.$focus.'. About EGP '.$figure.' million has been allocated for the first year, according to documents reviewed by CairoTimes.',
                    $quote,
                    $closing,
                ];

                $status = match (true) {
                    $position % 37 === 0 => 'archived',
                    $position % 9 === 0 => 'draft',
                    default => 'published',
                };

                $authorEmails = $authorMap[$categorySlug];
                $author = $authors->get($authorEmails[$position % count($authorEmails)]);

                if (! $author) {
                    continue;
                }

                $article = Article::updateOrCreate(
                    ['slug' => Str::slug($title)],
                    [
                        'user_id' => $author->id,
                        'category_id' => $category->id,
                        'title' => $title,
                        'content' => implode("\n\n", $content),
                        'status' => $status,
                    ]
                );

                $createdAt = now()
                    ->subDays(1 + (($position * 11) % 240))
                    ->setTime(7 + ($position % 12), ($position * 7) % 60, 0);

                $article->forceFill([
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt->copy()->addMinutes(45),
                ])->saveQuietly();

                $pool = $profile['tags'];
                $tagIds = collect([
                    $pool[$n % count($pool)],
                    $pool[($n + 2) % count($pool)],
                    $pool[($n + 5) % count($pool)],
                ])
                    ->unique()
                    ->map(fn (string $tagSlug) => $tags[$tagSlug] ?? null)
                    ->filter()
                    ->all();

                $article->tags()->sync($tagIds);

                $position++;
            }
        }
    }

    /**
     * @return array<string, array<string, array<int, string>>>
     */
    private function generatedProfiles(): array
    {
        return [
            'politics' => [
                'subjects' => [
                    "the cabinet's new social protection package",
                    "the Senate's electoral reform bill",
                    'the national housing program',
                    'the Nile water cooperation track',
                    'the new municipal waste plan',
                    'the local elections timetable',
                ],
                'places' => ['Cairo', 'Alexandria', 'Giza', 'Luxor', 'Aswan', 'Mansoura'],
                'benefits' => [
                    'expand cash support for low-income families',
                    'make the ballot process easier to follow',
                    'speed up construction of affordable homes',
                    'open a more stable channel for regional water talks',
                    'clean up collection routes and cut illegal dumping',
                    'give voters clearer information about candidates',
                ],
                'risks' => [
                    'payments could reach rural areas more slowly than promised',
                    'smaller parties could struggle to meet the new paperwork rules',
                    'construction costs could outrun the budget',
                    'talks could stall without a binding timetable',
                    'new fees could hit informal waste pickers',
                    'low turnout could weaken the result',
                ],
                'focuses' => [
                    'enrollment, delivery and oversight',
                    'candidate registration and voter education',
                    'land allocation and financing',
                    'technical coordination and data sharing',
                    'contracting and recycling capacity',
                    'logistics and public information',
                ],
                'figures' => ['42', '1.8', '12', '340', '7.5', '96'],
                'roles' => [
                    'a senior official at the ministry',
                    'the program director',
                    'a local council member',
                    'an economist following the file',
                    'a spokesperson for the initiative',
                    'a researcher at a Cairo policy institute',
                ],
                'tags' => ['politics', 'parliament', 'egypt', 'cairo', 'social-policy', 'diplomacy', 'water', 'nile', 'gaza'],
            ],
            'business' => [
                'subjects' => [
                    'the Suez Canal logistics zone',
                    "the central bank's new lending framework",
                    "Egypt's non-oil export drive",
                    'the IPO program for state companies',
                    'renewable energy investment on the Red Sea coast',
                    'the customs digitization plan',
                ],
                'places' => ['Cairo', 'Alexandria', 'Suez', 'Port Said', 'Giza', 'Damietta'],
                'benefits' => [
                    'attract long-term investment and create logistics jobs',
                    'make credit cheaper for small manufacturers',
                    'help exporters win contracts in Europe and the Gulf',
                    'deepen the local capital market',
                    'add clean generation capacity and reduce fuel costs',
                    'cut clearance times at ports',
                ],
                'risks' => [
                    'land speculation could crowd out industrial users',
                    'smaller firms may still struggle to qualify',
                    'shipping disruptions could undermine the gains',
                    'valuation and governance questions remain unresolved',
                    'grid constraints could delay new projects',
                    'older brokers may lose business during the transition',
                ],
                'focuses' => [
                    'warehousing, rail links and customs services',
                    'eligibility rules and transparency',
                    'quality standards and new markets',
                    'disclosure and pricing',
                    'grid connections and financing',
                    'training and system integration',
                ],
                'figures' => ['3.6', '15', '680', '2.1', '940', '58'],
                'roles' => [
                    'a senior official at the ministry',
                    'an economist at a Cairo bank',
                    'the project director',
                    'a trade lawyer following the file',
                    'an industry analyst',
                    'a spokesperson for the initiative',
                ],
                'tags' => ['business', 'economy', 'exports', 'suez-canal', 'shipping', 'startups', 'fintech', 'egypt', 'agriculture', 'creative-economy'],
            ],
            'culture' => [
                'subjects' => [
                    'the restoration of downtown Cairo cinemas',
                    "the Cairo Book Fair's new program",
                    'a wave of independent music venues',
                    "the national museum's youth program",
                    'the Egyptian film showcase at regional festivals',
                    'a new fund for independent publishers',
                ],
                'places' => ['Cairo', 'Alexandria', 'Giza', 'Luxor', 'Aswan', 'Mansoura'],
                'benefits' => [
                    'bring audiences back to the city center',
                    'give small presses access to translation funding',
                    'create paid work for young musicians and technicians',
                    "connect school students with the country's collections",
                    'open distribution deals for Egyptian directors',
                    'help independent bookshops widen their catalogue',
                ],
                'risks' => [
                    'rising rents could push out the businesses that give the area its character',
                    'commercial bestsellers could crowd out experimental writing',
                    'noise and licensing disputes could limit late shows',
                    'transport costs could keep public schools away',
                    'festival slots may favor established names',
                    'distribution remains the hardest part of the chain',
                ],
                'focuses' => [
                    'preservation, programming and affordable tickets',
                    'editing, translation and distribution',
                    'soundproofing, licensing and fair pay',
                    'teacher training and transport',
                    'sales agents and regional partnerships',
                    'bookshop partnerships and marketing',
                ],
                'figures' => ['18', '6.5', '220', '1.4', '75', '32'],
                'roles' => [
                    'a programmer at the festival',
                    'the project director',
                    'a curator involved in the plan',
                    'an independent publisher',
                    'a film critic following the scene',
                    'a spokesperson for the initiative',
                ],
                'tags' => ['culture', 'film', 'arts', 'heritage', 'literature', 'cairo', 'creative-economy', 'opinion'],
            ],
            'sports' => [
                'subjects' => [
                    "Al Ahly's title run",
                    "the national team's World Cup qualifying campaign",
                    "Egypt's squash academy program",
                    'the new Egyptian Premier League season',
                    "Zamalek's squad rebuild",
                    'the grassroots football drive in the Delta',
                ],
                'places' => ['Cairo', 'Alexandria', 'Giza', 'Mansoura', 'Port Said', 'Damietta'],
                'benefits' => [
                    'bring consistency to a squad hit by injuries',
                    'give younger players meaningful minutes',
                    'widen the talent pool beyond Cairo and Alexandria',
                    'raise broadcast and sponsorship revenue',
                    'balance experience with new signings',
                    'give village teams better pitches and coaching',
                ],
                'risks' => [
                    'fixture congestion could cost points in the run-in',
                    'expectations may outrun a young squad',
                    'funding could dry up after the first year',
                    'clubs may struggle with the tighter calendar',
                    'rebuilding takes time the table does not allow',
                    'talent can still be lost to poor administration',
                ],
                'focuses' => [
                    'recovery, rotation and set pieces',
                    'fitness, travel and squad depth',
                    'coaching, equipment and school links',
                    'stadium standards and youth rules',
                    'recruitment and wage structure',
                    'pitches, referees and local leagues',
                ],
                'figures' => ['25', '4', '120', '9', '3.2', '60'],
                'roles' => [
                    "the club's technical director",
                    'a coach working with the squad',
                    'an official at the federation',
                    'a sports economist',
                    'a former national team player',
                    'a spokesperson for the initiative',
                ],
                'tags' => ['sports', 'football', 'al-ahly', 'zamalek', 'national-team', 'squash', 'cairo', 'egypt'],
            ],
            'technology' => [
                'subjects' => [
                    "Egypt's Arabic AI language project",
                    'the fintech sandbox at the central bank',
                    'a new data protection framework',
                    'the startup law now under review',
                    'rural internet expansion',
                    "the space agency's satellite program",
                ],
                'places' => ['Cairo', 'Alexandria', 'Giza', 'Aswan', 'Mansoura', 'Port Said'],
                'benefits' => [
                    'make digital services work better in Arabic',
                    'let startups test products under supervision',
                    'give companies clearer rules for handling personal data',
                    'simplify registration and fundraising',
                    'connect schools and clinics outside major cities',
                    'improve mapping and climate monitoring',
                ],
                'risks' => [
                    'access to computing power remains expensive',
                    'fraud and weak digital literacy could limit adoption',
                    'compliance costs could overwhelm small firms',
                    'investors may wait for secondary rules',
                    'coverage targets could slip without maintenance funding',
                    'procurement delays could push back launches',
                ],
                'focuses' => [
                    'open datasets, evaluation and talent',
                    'consumer protection and interoperability',
                    'consent, security and enforcement',
                    'tax treatment and dispute resolution',
                    'fibre backhaul and affordability',
                    'ground stations and data sharing',
                ],
                'figures' => ['150', '8', '2.7', '45', '610', '1.3'],
                'roles' => [
                    'a researcher at a Cairo university',
                    'the program director',
                    'a founder in the sandbox',
                    'a lawyer specializing in technology',
                    'an engineer on the project',
                    'a spokesperson for the initiative',
                ],
                'tags' => ['technology', 'artificial-intelligence', 'startups', 'fintech', 'space', 'climate', 'water', 'agriculture'],
            ],
            'travel' => [
                'subjects' => [
                    'the new eco-tourism plan for the Western Desert',
                    'the visitor cap on fragile oasis sites',
                    'a new Red Sea ferry route',
                    'the push for heritage tours beyond the main monuments',
                    'the Alexandria corniche redesign',
                    'the new desert camping framework',
                ],
                'places' => ['Fayoum', 'Siwa', 'Luxor', 'Aswan', 'Alexandria', 'Marsa Alam'],
                'benefits' => [
                    'spread visitors beyond the traditional circuit',
                    'protect fragile sites while keeping revenue local',
                    'cut road travel and emissions',
                    'give guides steadier year-round work',
                    'open more of the waterfront to pedestrians',
                    'make remote areas safer and cleaner',
                ],
                'risks' => [
                    'unregulated tours could damage the very sites they sell',
                    'limits could hurt small operators in the short term',
                    'ticket prices may keep ferries out of reach',
                    'crowding could shift to lesser-known tombs',
                    'rising property prices could displace residents',
                    'permits could be slow and unevenly enforced',
                ],
                'focuses' => [
                    'guides, waste and water use',
                    'entry rules and community benefits',
                    'schedules, safety and pricing',
                    'ticketing and site management',
                    'shade, seating and storm protection',
                    'licensing and rescue services',
                ],
                'figures' => ['14', '2.2', '260', '38', '5.4', '72'],
                'roles' => [
                    'a local guide',
                    'the project director',
                    'an official at the tourism ministry',
                    'a conservation architect',
                    'a hotel owner in the region',
                    'a spokesperson for the initiative',
                ],
                'tags' => ['travel', 'tourism', 'fayoum', 'siwa', 'alexandria', 'heritage', 'egypt', 'climate', 'nile'],
            ],
            'food-and-drink' => [
                'subjects' => [
                    "Cairo's specialty coffee boom",
                    'the koshari franchise expansion',
                    'a new street food licensing scheme',
                    'the Delta olive oil cooperative',
                    'the farm-to-table movement',
                    "Alexandria's seafood restaurant scene",
                ],
                'places' => ['Cairo', 'Alexandria', 'Giza', 'Mansoura', 'Damietta', 'Port Said'],
                'benefits' => [
                    'create jobs for young baristas and roasters',
                    'bring a familiar meal to new neighborhoods',
                    'make inspections clearer and safer for vendors',
                    'help small producers reach premium buyers',
                    'shorten supply chains and improve freshness',
                    'draw visitors back to the waterfront',
                ],
                'risks' => [
                    'rising bean prices could squeeze small cafes',
                    'standardization could flatten the food\'s character',
                    'fees could push vendors further into the informal economy',
                    'export logistics remain slow and expensive',
                    'seasonal supply can make menus unpredictable',
                    'fish stocks and prices are under pressure',
                ],
                'focuses' => [
                    'sourcing, training and fair wages',
                    'kitchen standards and local hiring',
                    'hygiene, carts and waste collection',
                    'milling, packaging and certification',
                    'logistics, pricing and seasonality',
                    'sourcing, refrigeration and licensing',
                ],
                'figures' => ['9', '1.1', '48', '3.3', '27', '180'],
                'roles' => [
                    'a cafe owner in Zamalek',
                    'the franchise director',
                    'a food safety inspector',
                    'a producer from Beheira',
                    'a chef working with local farms',
                    'a restaurant owner in Alexandria',
                ],
                'tags' => ['food', 'coffee', 'koshari', 'cairo', 'alexandria', 'creative-economy'],
            ],
            'opinion' => [
                'subjects' => [
                    "Cairo's public transport overhaul",
                    "Egypt's water strategy",
                    'the case for creative industries',
                    'the future of downtown Cairo',
                    'education reform',
                    'the value of public space',
                ],
                'places' => ['Cairo', 'Alexandria', 'Giza', 'Mansoura', 'Aswan', 'Port Said'],
                'benefits' => [
                    'cut commuting times and emissions',
                    'secure more reliable water for farms and cities',
                    'create exportable products and durable jobs',
                    'bring residents and visitors back to the center',
                    'give teachers better training and support',
                    'improve health, safety and neighborhood life',
                ],
                'risks' => [
                    'new capacity can be outpaced by sprawl',
                    'pricing reforms can hit poor households hardest',
                    'funding can favor prestige projects over working artists',
                    'restoration without maintenance repeats old mistakes',
                    'reforms can stall without stability and pay',
                    'design can exclude the people who need it most',
                ],
                'focuses' => [
                    'fares, frequency and integration',
                    'irrigation efficiency and reuse',
                    'finance, copyright and workspaces',
                    'housing, transport and small business',
                    'teacher pay and classroom resources',
                    'maintenance, shade and access',
                ],
                'figures' => ['30', '5.8', '1.6', '24', '110', '3'],
                'roles' => [
                    'an urban planner',
                    'an economist',
                    'a cultural policy researcher',
                    'an architect',
                    'a teacher',
                    'a community organizer',
                ],
                'tags' => ['opinion', 'egypt', 'cairo', 'public-spaces', 'urbanism', 'water', 'nile', 'creative-economy', 'social-policy'],
            ],
        ];
    }
}
