<?php

namespace Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\LanguageAdvanced\Database\Seeders\Traits\HasTranslationLoader;
use Botble\Restaurant\Models\MenuCategory;
use Botble\Restaurant\Models\MenuItem;
use Botble\Restaurant\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RestaurantSeeder extends BaseSeeder
{
    use HasTranslationLoader;

    public function run(): void
    {
        MenuCategory::query()->truncate();
        MenuItem::query()->truncate();
        Reservation::query()->truncate();

        if (Schema::hasTable('restaurant_menu_categories_translations')) {
            DB::table('restaurant_menu_categories_translations')->truncate();
        }

        if (Schema::hasTable('restaurant_menu_items_translations')) {
            DB::table('restaurant_menu_items_translations')->truncate();
        }

        $locales = ['ar', 'vi', 'fr', 'id', 'tr'];
        $categoryTranslations = $this->loadAllTranslations('menu-categories', $locales);
        $itemTranslations = $this->loadAllTranslations('menu-items', $locales);

        $categories = [
            [
                'name' => 'Appetizers',
                'description' => 'Start your meal with our delicious appetizers',
                'image' => 'resource/appetizers1.jpg',
                'order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'Main Dishes',
                'description' => 'Our signature main courses prepared with finest ingredients',
                'image' => 'resource/maindish1.jpg',
                'order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'Desserts',
                'description' => 'Sweet endings to your perfect meal',
                'image' => 'resource/dessert1.jpg',
                'order' => 3,
                'is_featured' => true,
            ],
            [
                'name' => 'Beverages',
                'description' => 'Refreshing drinks and fine wines',
                'image' => 'resource/menus-wine.jpg',
                'order' => 4,
                'is_featured' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = MenuCategory::query()->create($categoryData);

            foreach ($locales as $locale) {
                $translation = $categoryTranslations[$locale][$categoryData['name']] ?? [];

                if (empty($translation)) {
                    continue;
                }

                DB::table('restaurant_menu_categories_translations')->insert([
                    'lang_code' => $locale,
                    'restaurant_menu_categories_id' => $category->getKey(),
                    'name' => $translation['name'] ?? null,
                    'description' => $translation['description'] ?? null,
                ]);
            }
        }

        $menuItems = [
            [
                'name' => 'Stuffed Mushrooms',
                'description' => 'Flavorful, filled with panko bread crumbs, pine nuts, parsley, sun-dried tomatoes, and cheese.',
                'price' => 25.00,
                'category_id' => 1,
                'is_featured' => true,
                'is_vegetarian' => true,
                'image' => 'resource/special-dish2.png',
                'order' => 1,
            ],
            [
                'name' => 'Jalapeno Poppers',
                'description' => 'Greek yogurt filling instead of a traditional cream cheese one. it\'s every bit as delicious',
                'price' => 29.00,
                'category_id' => 1,
                'is_featured' => true,
                'image' => 'resource/dish2.png',
                'order' => 2,
            ],
            [
                'name' => 'Caprese Skewers',
                'description' => 'Drizzle these colorful skewers with an easy balsamic reduction for a pop of sweet tangy flavor.',
                'price' => 45.00,
                'category_id' => 1,
                'is_featured' => true,
                'is_vegetarian' => true,
                'image' => 'resource/dish3.png',
                'order' => 3,
            ],
            [
                'name' => 'Greek Salad',
                'description' => 'Tomatoes, green bell pepper, sliced cucumber onion, olives, and feta cheese.',
                'price' => 50.00,
                'category_id' => 1,
                'is_featured' => true,
                'is_vegetarian' => true,
                'image' => 'resource/dish4.png',
                'order' => 4,
            ],
            [
                'name' => 'Roasted Salmon',
                'description' => 'Tomatoes, green bell pepper, sliced cucumber onion, olives, and feta cheese.',
                'price' => 25.50,
                'category_id' => 2,
                'is_featured' => true,
                'image' => 'resource/dish5.png',
                'order' => 1,
            ],
            [
                'name' => 'Baked Eggplant',
                'description' => 'Vegetables, cheeses, ground meats, tomato sauce, seasonings and spices',
                'price' => 40.00,
                'category_id' => 2,
                'is_featured' => true,
                'is_vegetarian' => true,
                'image' => 'resource/dessertdish3.png',
                'order' => 2,
            ],
            [
                'name' => 'Steamed Crab Legs',
                'description' => 'Succulent crab legs steamed to perfection, served with drawn butter and fresh lemon wedges.',
                'price' => 10.00,
                'category_id' => 2,
                'is_featured' => true,
                'image' => 'resource/special-dish4.png',
                'order' => 3,
            ],
            [
                'name' => 'Skirt Steak',
                'description' => 'Vegetables, cheeses, ground meats, tomato sauce, seasonings and spices.',
                'price' => 39.00,
                'category_id' => 2,
                'is_featured' => true,
                'image' => 'resource/dessertdish4.png',
                'order' => 4,
            ],
            [
                'name' => 'Chocolate mousse',
                'description' => 'flavorful, filled with panko bread crumbs, pine nuts, parsley, sun-dried tomatoes, and cheese.',
                'price' => 25.00,
                'category_id' => 3,
                'is_featured' => true,
                'is_vegetarian' => true,
                'image' => 'resource/dessertdish1.png',
                'order' => 1,
            ],
            [
                'name' => 'Pavlova',
                'description' => 'Greek yogurt filling instead of a traditional cream cheese one. it\'s every bit as delicious',
                'price' => 29.00,
                'category_id' => 3,
                'is_vegetarian' => true,
                'is_featured' => true,
                'image' => 'resource/dessertdish2.png',
                'order' => 2,
            ],
            [
                'name' => 'Apple crumble',
                'description' => 'Drizzle these colorful skewers with an easy balsamic reduction for a pop of sweet tangy flavor.',
                'price' => 45.00,
                'category_id' => 3,
                'is_vegetarian' => true,
                'image' => 'resource/apple-crumble.jpg',
                'order' => 3,
            ],
            [
                'name' => 'Crème Brulee',
                'description' => 'Tomatoes, green bell pepper, sliced cucumber onion, olives, and feta cheese.',
                'price' => 50.00,
                'category_id' => 3,
                'is_vegetarian' => true,
                'is_featured' => true,
                'image' => 'resource/dessertdish4.png',
                'order' => 4,
            ],
            [
                'name' => 'Tiramisu',
                'description' => 'Classic Italian dessert with layers of coffee-soaked ladyfingers and mascarpone cream.',
                'price' => 35.00,
                'category_id' => 3,
                'is_vegetarian' => true,
                'image' => 'resource/tiramisu.jpg',
                'order' => 5,
            ],
            [
                'name' => 'Fresh Fruit Tart',
                'description' => 'Buttery pastry crust filled with vanilla custard and topped with seasonal fresh fruits.',
                'price' => 28.00,
                'category_id' => 3,
                'is_vegetarian' => true,
                'image' => 'resource/fruit-tart.jpg',
                'order' => 6,
            ],
            [
                'name' => 'House Wine Selection',
                'description' => 'Carefully selected red and white wines from local vineyards.',
                'price' => 45.00,
                'category_id' => 4,
                'is_featured' => true,
                'image' => 'resource/drink-1.png',
                'order' => 1,
            ],
            [
                'name' => 'Craft Beer',
                'description' => 'Local craft beer selection on tap and in bottles.',
                'price' => 15.00,
                'category_id' => 4,
                'is_featured' => true,
                'image' => 'resource/drink-2.png',
                'order' => 2,
            ],
            [
                'name' => 'Fresh Juice',
                'description' => 'Freshly squeezed orange, apple, or mixed fruit juices.',
                'price' => 12.00,
                'category_id' => 4,
                'is_featured' => true,
                'is_vegetarian' => true,
                'is_vegan' => true,
                'is_gluten_free' => true,
                'image' => 'resource/drink-3.png',
                'order' => 3,
            ],
            [
                'name' => 'Specialty Coffee',
                'description' => 'Premium coffee beans prepared as espresso, cappuccino, or latte.',
                'price' => 8.00,
                'category_id' => 4,
                'is_vegetarian' => true,
                'is_vegan' => true,
                'is_gluten_free' => true,
                'image' => 'resource/drink-4.png',
                'order' => 4,
            ],
            [
                'name' => 'Tropical Mocktail',
                'description' => 'Refreshing non-alcoholic blend of tropical fruits with mint and sparkling water.',
                'price' => 14.00,
                'category_id' => 4,
                'is_vegetarian' => true,
                'is_vegan' => true,
                'is_gluten_free' => true,
                'image' => 'resource/mocktail.jpg',
                'order' => 5,
            ],
            [
                'name' => 'Signature Iced Tea',
                'description' => 'House-made iced tea infused with fresh herbs and citrus, served over ice.',
                'price' => 10.00,
                'category_id' => 4,
                'is_vegetarian' => true,
                'is_vegan' => true,
                'is_gluten_free' => true,
                'image' => 'resource/iced-tea.jpg',
                'order' => 6,
            ],
            [
                'name' => 'Butternut Pumpkin',
                'description' => 'Avocados with crab meat, red onion, crab salad stuffed bell pepper, Vegetables, cheeses.',
                'price' => 15.00,
                'category_id' => 1,
                'is_featured' => true,
                'image' => 'resource/special-dish3.png',
                'order' => 5,
            ],
            [
                'name' => 'Bruschetta',
                'description' => 'Toasted bread topped with fresh tomatoes, basil, garlic, and olive oil.',
                'price' => 22.00,
                'category_id' => 1,
                'is_vegetarian' => true,
                'is_vegan' => true,
                'image' => 'resource/bruschetta.jpg',
                'order' => 6,
            ],
            [
                'name' => 'Opu Fish',
                'description' => 'Vegetables, cheeses, ground meats, tomato sauce, seasonings. Small bites, big flavors.',
                'price' => 12.00,
                'category_id' => 2,
                'is_featured' => true,
                'image' => 'resource/special-dish4.png',
                'order' => 6,
            ],
            [
                'name' => 'Tokusen Wagyu',
                'description' => 'Tomatoes, green bell pepper, sliced cucumber onion, olives, avocados with crab meat.',
                'price' => 45.00,
                'category_id' => 2,
                'is_featured' => true,
                'image' => 'resource/dish1.png',
                'order' => 5,
            ],
        ];

        foreach ($menuItems as $itemData) {
            $item = MenuItem::query()->create($itemData);

            foreach ($locales as $locale) {
                $translation = $itemTranslations[$locale][$itemData['name']] ?? [];

                if (empty($translation)) {
                    continue;
                }

                DB::table('restaurant_menu_items_translations')->insert([
                    'lang_code' => $locale,
                    'restaurant_menu_items_id' => $item->getKey(),
                    'name' => $translation['name'] ?? null,
                    'description' => $translation['description'] ?? null,
                ]);
            }
        }

        $reservations = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'phone' => '+1-555-0123',
                'number_of_guests' => 4,
                'reservation_date' => Carbon::now()->addDays()->format('Y-m-d'),
                'reservation_time' => '19:00',
                'special_requests' => 'Birthday celebration - need a table with good ambiance',
                'status' => 'confirmed',
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.j@example.com',
                'phone' => '+1-555-0456',
                'number_of_guests' => 2,
                'reservation_date' => Carbon::now()->addDays(2)->format('Y-m-d'),
                'reservation_time' => '20:30',
                'special_requests' => 'Anniversary dinner',
                'status' => 'pending',
            ],
            [
                'name' => 'Michael Brown',
                'email' => 'mike.brown@example.com',
                'phone' => '+1-555-0789',
                'number_of_guests' => 6,
                'reservation_date' => Carbon::now()->addDays(3)->format('Y-m-d'),
                'reservation_time' => '18:30',
                'special_requests' => 'Business dinner - need quiet table',
                'status' => 'confirmed',
            ],
        ];

        foreach ($reservations as $reservationData) {
            Reservation::query()->create($reservationData);
        }
    }
}
