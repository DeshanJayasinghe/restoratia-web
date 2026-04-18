<?php

namespace Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\LanguageAdvanced\Database\Seeders\Traits\HasTranslationLoader;
use Botble\Restaurant\Models\Chef;
use Botble\Slug\Facades\SlugHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChefSeeder extends BaseSeeder
{
    use HasTranslationLoader;

    public function run(): void
    {
        Chef::query()->truncate();

        if (Schema::hasTable('restaurant_chefs_translations')) {
            DB::table('restaurant_chefs_translations')->truncate();
        }

        $locales = ['ar', 'vi', 'fr', 'id', 'tr'];
        $chefTranslations = $this->loadAllTranslations('chefs', $locales);

        $chefs = [
            [
                'name' => 'Master Chef Lorenzo',
                'title' => 'Executive Chef',
                'bio' => 'With over 25 years of culinary expertise, Chef Lorenzo brings a perfect blend of traditional Italian cuisine and modern cooking techniques. His passion for fresh, locally-sourced ingredients shines through in every dish.',
                'image' => 'resource/team-1.jpg',
                'badge' => 'general/chefcap.png',
                'experience_years' => 25,
                'specialties' => ['Italian Cuisine', 'Molecular Gastronomy', 'Wine Pairing'],
                'social_links' => [
                    'facebook' => 'https://www.facebook.com/',
                    'twitter' => 'https://www.twitter.com/',
                    'instagram' => 'https://www.instagram.com/',
                    'linkedin' => 'https://www.linkedin.com/',
                ],
                'order' => 1,
            ],
            [
                'name' => 'Chef Isabella Martinez',
                'title' => 'Pastry Chef',
                'bio' => 'Award-winning pastry chef Isabella creates heavenly desserts that are both visually stunning and deliciously memorable. Her innovative approach to traditional desserts has earned her recognition across the culinary world.',
                'image' => 'resource/team-2.jpg',
                'experience_years' => 15,
                'specialties' => ['French Pastries', 'Artisan Chocolates', 'Wedding Cakes'],
                'social_links' => [
                    'facebook' => 'https://www.facebook.com/',
                    'instagram' => 'https://www.instagram.com/',
                    'pinterest' => 'https://www.pinterest.com/',
                ],
                'order' => 2,
            ],
            [
                'name' => 'Chef James Chen',
                'title' => 'Sous Chef',
                'bio' => 'Chef James brings his Asian-fusion expertise to our kitchen, creating unique flavor combinations that surprise and delight. His attention to detail and innovative plating techniques make every dish a work of art.',
                'image' => 'resource/team-3.jpg',
                'experience_years' => 12,
                'specialties' => ['Asian Fusion', 'Seafood', 'Sushi'],
                'social_links' => [
                    'twitter' => 'https://www.twitter.com/',
                    'instagram' => 'https://www.instagram.com/',
                    'youtube' => 'https://www.youtube.com/',
                ],
                'order' => 3,
            ],
            [
                'name' => 'Chef Sophie Dubois',
                'title' => 'Head Chef - French Cuisine',
                'bio' => 'Trained in the finest kitchens of Paris, Chef Sophie brings authentic French culinary traditions to our restaurant. Her mastery of classic techniques and seasonal ingredients creates unforgettable dining experiences.',
                'image' => 'resource/team-4.jpg',
                'experience_years' => 20,
                'specialties' => ['French Cuisine', 'Sauces', 'Farm-to-Table'],
                'social_links' => [
                    'facebook' => 'https://www.facebook.com/',
                    'instagram' => 'https://www.instagram.com/',
                    'linkedin' => 'https://www.linkedin.com/',
                    'dribbble' => 'https://dribbble.com/',
                ],
                'order' => 4,
            ],
        ];

        foreach ($chefs as $chef) {
            /**
             * @var Chef $model
             */
            $model = Chef::query()->create($chef);

            SlugHelper::createSlug($model);

            foreach ($locales as $locale) {
                $translation = $chefTranslations[$locale][$chef['name']] ?? [];

                if (empty($translation)) {
                    continue;
                }

                DB::table('restaurant_chefs_translations')->insert([
                    'lang_code' => $locale,
                    'restaurant_chefs_id' => $model->getKey(),
                    'name' => $translation['name'] ?? null,
                    'title' => $translation['title'] ?? null,
                    'bio' => $translation['bio'] ?? null,
                ]);
            }
        }
    }
}
