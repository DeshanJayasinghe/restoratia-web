<?php

namespace Database\Seeders;

use Botble\ACL\Models\User;
use Botble\Base\Supports\BaseSeeder;
use Botble\Gallery\Database\Traits\HasGallerySeeder;
use Botble\Gallery\Models\Gallery;
use Botble\Gallery\Models\GalleryMeta;
use Botble\LanguageAdvanced\Database\Seeders\Traits\HasTranslationLoader;
use Botble\Slug\Facades\SlugHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GallerySeeder extends BaseSeeder
{
    use HasGallerySeeder;
    use HasTranslationLoader;

    public function run(): void
    {
        Gallery::query()->truncate();
        GalleryMeta::query()->truncate();

        if (Schema::hasTable('galleries_translations')) {
            DB::table('galleries_translations')->truncate();
        }

        $this->uploadFiles('galleries');
        $this->uploadFiles('resource');

        $locales = ['ar', 'vi', 'fr', 'id', 'tr'];
        $galleryTranslations = $this->loadAllTranslations('galleries', $locales);

        $galleries = [
            [
                'name' => 'Restaurant Gallery',
                'description' => 'Photos of our restaurant, food, and ambiance',
                'images' => [
                    $this->filePath('galleries/gallery-1.jpg'),
                    $this->filePath('galleries/gallery-2.jpg'),
                    $this->filePath('galleries/gallery-3.jpg'),
                    $this->filePath('galleries/gallery-4.jpg'),
                    $this->filePath('galleries/gallery-5.jpg'),
                    $this->filePath('galleries/gallery-6.jpg'),
                ],
            ],
            [
                'name' => 'Food Gallery',
                'description' => 'Delicious dishes from our menu',
                'images' => [
                    $this->filePath('galleries/food-1.jpg'),
                    $this->filePath('galleries/food-2.jpg'),
                    $this->filePath('galleries/food-3.jpg'),
                    $this->filePath('galleries/food-4.jpg'),
                    $this->filePath('galleries/food-5.jpg'),
                    $this->filePath('galleries/food-6.jpg'),
                    $this->filePath('galleries/food-7.jpg'),
                    $this->filePath('galleries/food-8.jpg'),
                ],
            ],
            [
                'name' => 'Featured Gallery',
                'description' => 'Our best moments captured',
                'images' => [
                    $this->filePath('resource/insta1.jpg'),
                    $this->filePath('resource/insta2.jpg'),
                    $this->filePath('resource/insta3.jpg'),
                    $this->filePath('resource/insta4.jpg'),
                ],
            ],
            [
                'name' => 'Special Events',
                'description' => 'Celebrations and special occasions at our restaurant',
                'images' => [
                    $this->filePath('galleries/gallery-3.jpg'),
                    $this->filePath('galleries/gallery-4.jpg'),
                    $this->filePath('galleries/food-5.jpg'),
                    $this->filePath('galleries/food-6.jpg'),
                    $this->filePath('galleries/gallery-5.jpg'),
                    $this->filePath('galleries/gallery-6.jpg'),
                ],
            ],
            [
                'name' => 'Our Chef Team',
                'description' => 'Meet our talented culinary professionals',
                'images' => [
                    $this->filePath('galleries/chef-team-1.jpg'),
                    $this->filePath('galleries/chef-team-2.jpg'),
                    $this->filePath('galleries/chef-team-3.jpg'),
                    $this->filePath('galleries/chef-team-4.jpg'),
                    $this->filePath('galleries/chef-team-5.jpg'),
                    $this->filePath('galleries/chef-team-6.jpg'),
                ],
            ],
            [
                'name' => 'Restaurant Ambiance',
                'description' => 'Experience the atmosphere of our dining spaces',
                'images' => [
                    $this->filePath('galleries/ambiance-1.jpg'),
                    $this->filePath('galleries/ambiance-2.jpg'),
                    $this->filePath('galleries/ambiance-3.jpg'),
                    $this->filePath('galleries/ambiance-4.jpg'),
                    $this->filePath('galleries/ambiance-5.jpg'),
                    $this->filePath('galleries/ambiance-6.jpg'),
                    $this->filePath('galleries/ambiance-7.jpg'),
                    $this->filePath('galleries/ambiance-8.jpg'),
                ],
            ],
        ];

        foreach ($galleries as $galleryData) {
            $gallery = $this->createGalleryWithMeta(
                $galleryData['name'],
                $galleryData['description'],
                $galleryData['images']
            );

            foreach ($locales as $locale) {
                $translation = $galleryTranslations[$locale][$galleryData['name']] ?? [];

                if (empty($translation)) {
                    continue;
                }

                DB::table('galleries_translations')->insert([
                    'lang_code' => $locale,
                    'galleries_id' => $gallery->getKey(),
                    'name' => $translation['name'] ?? null,
                    'description' => $translation['description'] ?? null,
                ]);
            }
        }
    }

    protected function createGalleryWithMeta(string $name, string $description, array $images): Gallery
    {
        $userId = User::query()->value('id');

        $featuredImage = $images[0] ?? null;

        /**
         * @var Gallery $gallery
         */
        $gallery = Gallery::query()->create([
            'name' => $name,
            'description' => $description,
            'image' => $featuredImage,
            'is_featured' => 1,
            'order' => 0,
            'status' => 'published',
            'user_id' => $userId,
        ]);

        SlugHelper::createSlug($gallery);

        $imageDescription = match ($name) {
            'Our Chef Team' => 'Professional culinary team at work',
            'Restaurant Ambiance' => 'Elegant dining atmosphere and interior design',
            'Food Gallery' => 'Exquisite dishes from our kitchen',
            'Restaurant Gallery' => 'Showcasing our restaurant experience',
            'Featured Gallery' => 'Highlights from our restaurant',
            'Special Events' => 'Memorable celebrations and gatherings',
            default => 'Capturing special moments at Restoria',
        };

        $images = array_map(function ($image) use ($imageDescription) {
            return [
                'img' => $image,
                'description' => $imageDescription,
            ];
        }, $images);

        GalleryMeta::query()->create([
            'images' => $images,
            'reference_id' => $gallery->getKey(),
            'reference_type' => Gallery::class,
        ]);

        return $gallery;
    }
}
