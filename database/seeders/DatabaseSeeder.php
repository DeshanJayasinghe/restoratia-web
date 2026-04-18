<?php

namespace Database\Seeders;

use Botble\ACL\Database\Seeders\UserSeeder;
use Botble\Base\Supports\BaseSeeder;

use Botble\Restaurant\Database\Seeders\CurrencySeeder;

class DatabaseSeeder extends BaseSeeder
{
    public function run(): void
    {
        $this->prepareRun();

        $this->uploadFiles('sliders');
        $this->uploadFiles('resource');
        $this->uploadFiles('general');
        $this->uploadFiles('videos');

        $this->call([
            LanguageSeeder::class,
            UserSeeder::class,
            CurrencySeeder::class,
            RestaurantSeeder::class,
            ChefSeeder::class,
            BlogSeeder::class,
            TestimonialSeeder::class,
            PageSeeder::class,
            ThemeOptionSeeder::class,
            WidgetSeeder::class,
            MenuSeeder::class,
            GallerySeeder::class,
            CommentSeeder::class,
        ]);

        $this->finished();
    }
}
