<?php

namespace Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\LanguageAdvanced\Database\Seeders\Traits\HasTranslationLoader;
use Botble\Testimonial\Models\Testimonial;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TestimonialSeeder extends BaseSeeder
{
    use HasTranslationLoader;

    public function run(): void
    {
        Testimonial::query()->truncate();

        if (Schema::hasTable('testimonials_translations')) {
            DB::table('testimonials_translations')->truncate();
        }

        $locales = ['ar', 'vi', 'fr', 'id', 'tr'];
        $testimonialTranslations = $this->loadAllTranslations('testimonials', $locales);

        $testimonials = [
            [
                'name' => 'Sam Jhonson',
                'company' => '',
                'content' => 'An unforgettable dining experience! Every dish was a masterpiece, and the ambiance was simply perfect. From the first bite to the last, every moment was pure culinary bliss!',
                'image' => 'resource/author-thumb-1.jpg',
                'status' => 'published',
            ],
            [
                'name' => 'Ian Botham',
                'company' => '',
                'content' => 'An extraordinary dining journey! The flavors were rich, the presentation stunning, and the atmosphere just right. Each bite felt like art on a plate. Truly a must-try experience!',
                'image' => 'resource/author-thumb-2.jpg',
                'status' => 'published',
            ],
            [
                'name' => 'Dan Bitson',
                'company' => '',
                'content' => 'Every dish was bursting with flavor and creativity! The ambiance set the mood perfectly. From start to finish, it was a delightful culinary adventure.',
                'image' => 'resource/author-thumb-3.jpg',
                'status' => 'published',
            ],
            [
                'name' => 'Sam Jhonson',
                'company' => '',
                'content' => 'Such a memorable meal! The food was divine, beautifully plated, and the setting was cozy and elegant and delicious. A true gem for food lovers. We\'ll definitely be back for more!',
                'image' => 'resource/author-thumb-1.jpg',
                'status' => 'published',
            ],
            [
                'name' => 'Ian Botham',
                'company' => '',
                'content' => 'A delightful feast for all the senses! The food was sensational, and the ambiance added charm to the evening. Each course impressed us. A dining experience worth repeating again.',
                'image' => 'resource/author-thumb-2.jpg',
                'status' => 'published',
            ],
            [
                'name' => 'Dan Bitson',
                'company' => '',
                'content' => 'From the warm welcome to the last bite, everything was flawless. The dishes were exceptional, the vibe was perfect, and the service was top-notch. An absolute culinary!',
                'image' => 'resource/author-thumb-3.jpg',
                'status' => 'published',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            $model = Testimonial::query()->create($testimonial);

            foreach ($locales as $locale) {
                $translation = $testimonialTranslations[$locale][$testimonial['content']] ?? [];

                if (empty($translation)) {
                    continue;
                }

                DB::table('testimonials_translations')->insert([
                    'lang_code' => $locale,
                    'testimonials_id' => $model->getKey(),
                    'name' => $translation['name'] ?? null,
                    'content' => $translation['content'] ?? null,
                ]);
            }
        }
    }
}
