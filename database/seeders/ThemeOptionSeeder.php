<?php

namespace Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\LanguageAdvanced\Database\Seeders\Traits\HasThemeOptionSeeder as HasThemeOptionTranslationSeeder;
use Botble\Page\Database\Traits\HasPageSeeder;
use Botble\Theme\Database\Traits\HasThemeOptionSeeder;
use Botble\Theme\Supports\ThemeSupport;

class ThemeOptionSeeder extends BaseSeeder
{
    use HasThemeOptionSeeder;
    use HasThemeOptionTranslationSeeder;
    use HasPageSeeder;

    public function run(): void
    {
        $this->saveSettings([
            'admin_favicon' => $this->filePath('general/favicon.png'),
            'admin_logo' => $this->filePath('general/logo-white.png'),
        ]);

        $this->createThemeOptions([
            'favicon' => $this->filePath('general/favicon.png'),
            'logo' => $this->filePath('general/logo.png'),
            'logo_dark' => $this->filePath('general/logo.png'),
            'site_title' => 'Restoria - Fine Dining Restaurant',
            'seo_description' => 'Experience exceptional cuisine and elegant dining at Restoria. Book your table today for an unforgettable culinary journey.',
            'copyright' => 'Copyright © %Y Restoria. All Rights Reserved',
            'social_links' => ThemeSupport::getDefaultSocialLinksData(),
            'primary_color' => '#e6b15f',
            'secondary_color' => '#18312e',
            'heading_color' => '#ffffff',
            'text_color' => '#a7a7a7',
            'tp_primary_font' => 'Urbanist',
            'tp_heading_font' => 'Fraunces',
            'tp_body_font_size' => '16',
            'tp_h1_font_size' => '80',
            'tp_h2_font_size' => '60',
            'tp_h3_font_size' => '40',
            'tp_h4_font_size' => '30',
            'tp_h5_font_size' => '20',
            'tp_h6_font_size' => '16',
            'homepage_id' => $this->getPageId('Homepage'),
            'blog_page_id' => $this->getPageId('Blog'),
            'default_theme_mode' => 'dark',
            'blog_list_style' => 'style-1',
            'preloader_version' => 'v2',
            'hide_theme_mode_switcher' => 'no',
            'newsletter_popup_enable' => true,
            'newsletter_popup_image' => $this->filePath('resource/footer-1.jpg'),
            'newsletter_popup_title' => 'Stay Updated with Restoria',
            'newsletter_popup_subtitle' => 'Newsletter',
            'newsletter_popup_description' => 'Join our newsletter and discover our latest menu updates, special events, and exclusive dining offers.',
            'footer_logo' => $this->filePath('general/logo.png'),
            'footer_background_image' => $this->filePath('resource/footer-2.jpg'),
            'footer_text_color' => '#ffffff',
            'footer_background_color' => '#152c29',
            'footer_heading_color' => '#ffffff',
            'footer_border_color' => '#5e6f6d',
            'booking_phone' => '+1 123 456 7890',
            'email' => 'booking@restaurant.com',
            'book_table_url' => '/reservation',
            'restaurant_address' => 'Restoria, Arrondissement, Paris 9578',
            'opening_hours' => 'Daily : 8.00 am to 10.00 pm',
        ]);

        $this->seedThemeOptions(['ar', 'vi', 'fr', 'id', 'tr']);
    }
}
