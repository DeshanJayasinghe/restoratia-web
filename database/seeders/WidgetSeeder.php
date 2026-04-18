<?php

namespace Database\Seeders;

use Botble\LanguageAdvanced\Database\Seeders\BaseTranslationSeeder;
use Botble\LanguageAdvanced\Database\Seeders\Traits\HasWidgetSeeder as HasWidgetTranslationSeeder;
use Botble\Page\Database\Traits\HasPageSeeder;
use Botble\Widget\Database\Traits\HasWidgetSeeder;

class WidgetSeeder extends BaseTranslationSeeder
{
    use HasWidgetSeeder;
    use HasWidgetTranslationSeeder;
    use HasPageSeeder;

    public function run(): void
    {
        $this->createWidgets([
            [
                'widget_id' => 'SiteLogoWidget',
                'sidebar_id' => 'header_sidebar',
                'position' => 0,
                'data' => [],
            ],
            [
                'widget_id' => 'MainMenuWidget',
                'sidebar_id' => 'header_sidebar',
                'position' => 1,
                'data' => [],
            ],
            [
                'widget_id' => 'HeaderControlsWidget',
                'sidebar_id' => 'header_sidebar',
                'position' => 2,
                'data' => [],
            ],
            [
                'widget_id' => 'NewsletterWidget',
                'sidebar_id' => 'footer_primary_sidebar',
                'position' => 0,
                'data' => [
                    'title' => 'Our Newsletter',
                    'subtitle' => 'Subscribe us & Get 25% Off',
                    'description' => 'Get latest updates.',
                ],
            ],
            [
                'widget_id' => 'SiteContactWidget',
                'sidebar_id' => 'footer_primary_sidebar',
                'position' => 1,
                'data' => [
                    'title' => 'Visit Us',
                    'address' => 'Restaurant St, Delicious City, London 9578, UK',
                    'phone' => '+88-123-123456',
                    'email' => 'info@restoria.com',
                    'opening_hours' => 'Daily - 8.00 am to 10.00 pm',
                ],
            ],
            [
                'widget_id' => 'SiteCopyrightWidget',
                'sidebar_id' => 'footer_primary_sidebar',
                'position' => 2,
                'data' => [],
            ],
            [
                'widget_id' => 'SiteInformationWidget',
                'sidebar_id' => 'footer_sidebar',
                'position' => 0,
                'data' => [
                    'show_logo' => true,
                    'logo_height' => 35,
                    'show_contact_info' => true,
                    'contact_title' => 'Visit Us',
                    'address' => 'Restaurant St, Delicious City, London 9578, UK',
                    'opening_hours' => 'Daily - 8.00 am to 10.00 pm',
                    'email' => 'info@restoria.com',
                    'phone' => '+88-123-123456',
                    'booking_text' => 'Booking Request',
                    'show_newsletter' => true,
                    'newsletter_title' => 'Our Newsletter',
                    'newsletter_description' => 'Subscribe us & Get 25% Off. Get latest updates.',
                    'show_footer_image_1' => true,
                    'show_footer_image_2' => true,
                    'footer_image_1' => $this->filePath('resource/footer-1.jpg'),
                    'footer_image_2' => $this->filePath('resource/footer-2.jpg'),
                ],
            ],
            [
                'widget_id' => 'FooterBottomWidget',
                'sidebar_id' => 'footer_bottom_sidebar',
                'position' => 0,
                'data' => [
                    'show_copyright' => true,
                    'show_social_links' => true,
                    'show_developer_text' => true,
                    'developer_text' => 'Crafted by <a href="https://botble.com" target="_blank">Botble</a>',
                ],
            ],
            [
                'widget_id' => 'InfoBarWidget',
                'sidebar_id' => 'info_bar_sidebar',
                'position' => 0,
                'data' => [
                    'show_logo' => true,
                    'show_about' => true,
                    'about_title' => 'About Us',
                    'show_contact_info' => true,
                    'contact_title' => 'Contact Info',
                    'show_social_links' => true,
                    'address' => 'Restaurant St, Delicious City, London 9578, UK',
                    'phone' => '+88-123-123456',
                    'email' => 'info@restoria.com',
                    'about_text' => 'Welcome to Restoria, where culinary excellence meets warm hospitality. Our restaurant offers a unique dining experience that celebrates the finest ingredients and traditional cooking techniques.',
                ],
            ],
            [
                'widget_id' => 'RecentPostsWidget',
                'sidebar_id' => 'blog_sidebar',
                'position' => 0,
                'data' => [
                    'name' => 'Recent Posts',
                    'number_display' => 5,
                    'type' => 'recent',
                ],
            ],
            [
                'widget_id' => 'BlogCategoriesWidget',
                'sidebar_id' => 'blog_sidebar',
                'position' => 1,
                'data' => [
                    'name' => 'Categories',
                    'display_posts_count' => 'yes',
                    'category_ids' => [],
                ],
            ],
            [
                'widget_id' => 'TagsWidget',
                'sidebar_id' => 'blog_sidebar',
                'position' => 2,
                'data' => [
                    'name' => 'Tags',
                    'number_display' => 10,
                ],
            ],
        ]);

        $this->seedWidgets(['ar', 'vi', 'fr', 'id', 'tr']);
    }

    protected function applyWidgetTranslations(array $data, array $translations, string $locale): array
    {
        foreach (['name', 'title', 'subtitle', 'about', 'about_title', 'contact_title', 'booking_text', 'newsletter_title', 'description'] as $key) {
            if (isset($data[$key]) && is_string($data[$key])) {
                $data[$key] = $this->translateValue($translations, $data[$key]);
            }
        }

        return $data;
    }
}
