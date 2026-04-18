<?php

namespace Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\Blog\Database\Traits\HasBlogSeeder;
use Botble\LanguageAdvanced\Database\Seeders\Traits\HasTranslationLoader;

class BlogSeeder extends BaseSeeder
{
    use HasBlogSeeder;
    use HasTranslationLoader;

    public function run(): void
    {
        $this->uploadFiles('posts');

        $locales = ['ar', 'vi', 'fr', 'id', 'tr'];
        $categoryTranslations = $this->loadAllTranslations('categories', $locales);
        $tagTranslations = $this->loadAllTranslations('tags', $locales);
        $postTranslations = $this->loadAllTranslations('posts', $locales);

        $this->truncateBlogTranslations();

        $this->createBlogCategoriesWithTranslations($this->buildTranslatedItems([
            [
                'name' => 'Food & Cuisine',
                'description' => 'Exploring our culinary creations and dining experiences',
            ],
            [
                'name' => 'Chef\'s Corner',
                'description' => 'Insights and stories from our kitchen',
            ],
            [
                'name' => 'Wine & Beverages',
                'description' => 'Wine pairings and beverage recommendations',
            ],
            [
                'name' => 'Events & News',
                'description' => 'Restaurant events and latest updates',
            ],
            [
                'name' => 'Recipes & Tips',
                'description' => 'Cooking tips and signature recipes',
            ],
        ], $categoryTranslations, $locales));

        $this->createBlogTagsWithTranslations($this->buildTranslatedItems([
            ['name' => 'fine dining'],
            ['name' => 'chef special'],
            ['name' => 'seasonal menu'],
            ['name' => 'wine pairing'],
            ['name' => 'cooking tips'],
            ['name' => 'restaurant events'],
            ['name' => 'local ingredients'],
            ['name' => 'signature dishes'],
            ['name' => 'food culture'],
            ['name' => 'culinary art'],
        ], $tagTranslations, $locales));

        $posts = $this->createBlogPostsWithTranslations($this->buildTranslatedItems([
            [
                'name' => 'The Art of Seasonal Cooking: Why We Change Our Menu Every Quarter',
                'description' => 'Discover how seasonal ingredients inspire our ever-evolving menu and create unique dining experiences throughout the year.',
                'content' => '<h2>Embracing Nature\'s Calendar</h2>
                <p>At Restoria, we believe that great cuisine begins with exceptional ingredients. That\'s why we\'ve made a commitment to change our menu every quarter, aligning our offerings with the natural rhythm of the seasons. This philosophy isn\'t just about freshness – it\'s about capturing the essence of each season on your plate.</p>

                <h3>Spring: A Time of Renewal</h3>
                <img src="/storage/posts/spring-vegetables.jpg" alt="Fresh spring vegetables" class="img-fluid mb-3">
                <p>When spring arrives, our kitchen comes alive with vibrant greens and delicate flavors. We welcome tender asparagus, sweet peas, and fragrant herbs that have been dormant through winter. Our spring menu features dishes like pan-seared halibut with pea shoot salad and morel mushroom sauce, celebrating the earth\'s reawakening.</p>
                <p>This season, we\'re particularly excited about our partnership with Green Valley Farm, located just 20 miles from our restaurant. They supply us with the first harvest of baby vegetables, including rainbow carrots and purple potatoes that add both flavor and visual appeal to our plates.</p>

                <h3>Summer: Abundance and Celebration</h3>
                <img src="/storage/posts/summer-fruits.jpg" alt="Colorful summer fruits" class="img-fluid mb-3">
                <p>Summer brings an explosion of colors and flavors. Heirloom tomatoes, stone fruits, and fresh berries take center stage. Our summer menu is designed for lighter fare that doesn\'t compromise on satisfaction. Think chilled gazpacho with basil oil, grilled peach and burrata salads, and our famous berry pavlova that has become a customer favorite.</p>
                <p>We also introduce more outdoor dining options during summer, with special grill nights featuring locally sourced meats and vegetables cooked over open flames. The smoky char combined with the natural sweetness of summer produce creates unforgettable flavor combinations.</p>

                <h3>Autumn: Harvest and Warmth</h3>
                <img src="/storage/posts/autumn-harvest.jpg" alt="Autumn harvest vegetables" class="img-fluid mb-3">
                <p>As leaves turn golden, our menu shifts to heartier, warming dishes. Root vegetables, squashes, and wild mushrooms inspire rich, comforting creations. Our autumn menu features dishes like butternut squash ravioli with sage brown butter, and slow-braised short ribs with parsnip puree.</p>
                <p>This is also when we celebrate our annual Harvest Dinner, a special seven-course tasting menu that showcases the best of the season\'s bounty. Each course is paired with carefully selected wines from regional vineyards, creating a symphony of flavors that embodies the essence of fall.</p>

                <h3>Winter: Comfort and Sophistication</h3>
                <img src="/storage/posts/winter-dish.jpg" alt="Winter comfort dish" class="img-fluid mb-3">
                <p>Winter calls for indulgence and comfort. Our winter menu features robust flavors and luxurious ingredients. Think truffle-infused dishes, rich stews, and decadent desserts. We embrace techniques like braising and roasting to coax maximum flavor from winter ingredients.</p>
                <p>Our signature winter dish, the duck confit with cherry reduction and roasted Brussels sprouts, has become legendary among our regular guests. It perfectly encapsulates our philosophy: taking seasonal ingredients and elevating them through careful preparation and presentation.</p>

                <h3>The Challenge and Reward</h3>
                <p>Changing our menu quarterly isn\'t without its challenges. It requires constant innovation from our culinary team, ongoing training for our staff, and clear communication with our suppliers. However, the rewards far outweigh the challenges. Our guests enjoy a dynamic dining experience that never grows stale, and our chefs stay inspired and creative.</p>

                <h3>Looking Forward</h3>
                <p>As we look to the future, we\'re excited to continue this seasonal journey. We\'re currently working on incorporating more foraged ingredients and exploring preservation techniques like fermentation and pickling to bridge the seasons while maintaining our commitment to freshness and quality.</p>
                <p>Join us as we celebrate each season\'s unique offerings. Whether you\'re a regular guest or visiting for the first time, our seasonal menu ensures there\'s always something new to discover at Restoria.</p>',
                'author_id' => 1,
                'image' => $this->filePath('posts/seasonal-cooking.jpg'),
                'created_at' => '2025-01-15',
            ],
            [
                'name' => 'Behind the Pass: A Day in the Life of Our Executive Chef',
                'description' => 'Step into the kitchen and experience the intensity, creativity, and passion that goes into every dish at Restoria.',
                'content' => '<h2>4:30 AM - The Day Begins</h2>
                <img src="/storage/posts/kitchen-morning.jpg" alt="Early morning kitchen preparation" class="img-fluid mb-3">
                <p>While most of the city is still asleep, Executive Chef Marcus Chen is already at the Hunts Point Market, hand-selecting the freshest ingredients for tonight\'s service. "The best ingredients are gone by 6 AM," he explains, examining a crate of just-caught striped bass. "Being here early isn\'t just about getting first pick – it\'s about building relationships with vendors who save their best for chefs they trust."</p>

                <h3>7:00 AM - Kitchen Preparation</h3>
                <p>Back at Restoria, the kitchen slowly comes to life. Chef Marcus begins with a cup of coffee and a review of the previous night\'s service notes. Every detail matters – from a sauce that needed more acidity to a plating technique that slowed down service. These morning moments of reflection are crucial for continuous improvement.</p>
                <p>By 7:30, the prep team arrives. Chef Marcus leads the morning meeting, discussing the day\'s specials and any dietary restrictions for reserved guests. Today\'s special is inspired by the beautiful bass from the market – it will be served with a fennel and orange salad, black olive tapenade, and a delicate saffron beurre blanc.</p>

                <h3>10:00 AM - The Dance of Preparation</h3>
                <img src="/storage/posts/chef-plating.jpg" alt="Chef plating a dish" class="img-fluid mb-3">
                <p>The kitchen is now in full swing. Stocks simmer, bread dough rises, and the rhythmic sound of knives on cutting boards fills the air. Chef Marcus moves between stations, tasting, adjusting, and teaching. At the garde manger station, he shows a junior cook how to properly supreme an orange, removing every bit of bitter pith while preserving the fruit\'s shape.</p>
                <p>"Cooking at this level isn\'t just about following recipes," Chef Marcus explains. "It\'s about understanding why we do what we do. Why do we blanch vegetables before sautéing? Why do we rest meat after cooking? When you understand the why, you can adapt and innovate."</p>

                <h3>12:00 PM - Staff Meal and Education</h3>
                <p>The team gathers for family meal – a tradition Chef Marcus considers sacred. Today, the sous chef has prepared a hearty cassoulet using yesterday\'s leftover duck confit. It\'s a time for the team to eat, bond, and prepare mentally for service.</p>
                <p>After lunch, there\'s a brief training session. Today\'s topic: the new spring menu items. Each cook must prepare and plate the dishes they\'ll be responsible for during service. Chef Marcus tastes everything, offering feedback and ensuring consistency.</p>

                <h3>3:00 PM - The Calm Before the Storm</h3>
                <p>With mise en place complete, there\'s a brief lull. Chef Marcus uses this time to work on menu development, reviewing supplier lists, and experimenting with new flavor combinations. He\'s currently perfecting a dessert that combines white chocolate, matcha, and black sesame – a fusion that reflects his Chinese heritage and French training.</p>

                <h3>5:00 PM - Service Preparation</h3>
                <p>The energy shifts palpably. Servers arrive for their briefing, where Chef Marcus explains each dish in detail – not just ingredients, but the story behind them. "When servers understand and believe in what we\'re serving, that enthusiasm transfers to the guest," he says.</p>
                <p>Final preparations are made: sauces are finished, proteins are portioned, and garnishes are prepared. Chef Marcus tastes everything one more time, adjusting seasoning with the precision of a surgeon.</p>

                <h3>6:00 PM - Service Begins</h3>
                <img src="/storage/posts/kitchen-service.jpg" alt="Kitchen during service" class="img-fluid mb-3">
                <p>The first orders arrive, and the kitchen transforms into a ballet of controlled chaos. Chef Marcus stands at the pass, the critical junction between kitchen and dining room. Every plate that leaves the kitchen passes under his scrutiny. A microgreen out of place is adjusted, a sauce drizzle is perfected, a plate rim is wiped clean.</p>
                <p>"Behind!" "Heard!" "Fire table six!" The kitchen has its own language, a rapid-fire communication system that ensures 200 meals leave the kitchen flawlessly despite the pressure.</p>

                <h3>10:30 PM - Winding Down</h3>
                <p>As the last dessert leaves the pass, Chef Marcus finally allows himself a moment to breathe. But the work isn\'t over. He meets with the sous chefs to discuss the service – what went well, what could improve. Equipment is cleaned, inventory is taken, and orders are placed for tomorrow.</p>

                <h3>11:30 PM - Reflection</h3>
                <p>Before leaving, Chef Marcus walks through the now-quiet dining room. He thinks about the couples celebrating anniversaries, the business deals closed over dinner, the first dates that might lead to something more. "We\'re not just feeding people," he reflects. "We\'re creating memories, marking occasions, bringing joy. That\'s what makes the long hours worth it."</p>

                <h3>The Philosophy</h3>
                <p>After 20 years in professional kitchens, Chef Marcus has developed a philosophy that guides everything at Restoria: Respect the ingredient, perfect the technique, but never forget the human element. "A technically perfect dish without soul is just food," he says. "But when you cook with passion, with story, with connection – that\'s when you create something memorable."</p>
                <p>Tomorrow, he\'ll do it all again. And he wouldn\'t have it any other way.</p>',
                'author_id' => 1,
                'image' => $this->filePath('posts/chef-kitchen.jpg'),
                'created_at' => '2025-01-10',
            ],
            [
                'name' => 'The Perfect Pairing: Understanding Wine and Food Harmony',
                'description' => 'Our sommelier shares insights into the art and science of wine pairing, helping you elevate your dining experience.',
                'content' => '<h2>Beyond Red with Meat, White with Fish</h2>
                ...long content about wine pairing...',
                'author_id' => 1,
                'image' => $this->filePath('posts/wine-pairing.jpg'),
                'created_at' => '2025-01-05',
            ],
            [
                'name' => 'From Farm to Fork: Our Local Supplier Spotlight',
                'description' => 'Meet the dedicated farmers and artisans who provide the exceptional ingredients that make our dishes possible.',
                'content' => '<h2>Building a Community Through Food</h2>
                ...long content about local suppliers...',
                'author_id' => 1,
                'image' => $this->filePath('posts/farm-fresh.jpg'),
                'created_at' => '2024-12-28',
            ],
            [
                'name' => 'Creating Memories: Our Most Celebrated Special Events',
                'description' => 'From intimate proposals to grand celebrations, discover how Restoria creates unforgettable moments for our guests.',
                'content' => '<h2>Where Culinary Excellence Meets Life\'s Milestones</h2>
                ...long content about special events...',
                'author_id' => 1,
                'image' => $this->filePath('posts/restaurant-event.jpg'),
                'created_at' => '2024-12-20',
            ],
        ], $postTranslations, $locales));

        if (isset($posts[0])) {
            $posts[0]->categories()->attach([1, 5]);
            $posts[0]->tags()->attach([3, 7, 10]);
        }

        if (isset($posts[1])) {
            $posts[1]->categories()->attach([2]);
            $posts[1]->tags()->attach([2, 8, 10]);
        }

        if (isset($posts[2])) {
            $posts[2]->categories()->attach([3]);
            $posts[2]->tags()->attach([4, 1]);
        }

        if (isset($posts[3])) {
            $posts[3]->categories()->attach([1, 2]);
            $posts[3]->tags()->attach([7, 9, 3]);
        }

        if (isset($posts[4])) {
            $posts[4]->categories()->attach([4]);
            $posts[4]->tags()->attach([6, 1, 8]);
        }
    }

    protected function buildTranslatedItems(array $items, array $allTranslations, array $locales): array
    {
        foreach ($items as &$item) {
            $translations = [];

            foreach ($locales as $locale) {
                $localeTranslations = $allTranslations[$locale][$item['name']] ?? [];

                if (! empty($localeTranslations)) {
                    $translations[$locale] = $localeTranslations;
                }
            }

            if (! empty($translations)) {
                $item['translations'] = $translations;
            }
        }

        return $items;
    }
}
