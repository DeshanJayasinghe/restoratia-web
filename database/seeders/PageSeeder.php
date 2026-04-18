<?php

namespace Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\LanguageAdvanced\Database\Seeders\Traits\HasPageTranslation;
use Botble\LanguageAdvanced\Database\Seeders\Traits\HasTranslationLoader;
use Botble\Page\Database\Traits\HasPageSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PageSeeder extends BaseSeeder
{
    use HasPageSeeder;
    use HasPageTranslation;
    use HasTranslationLoader;

    public function run(): void
    {
        $this->truncatePages();

        if (Schema::hasTable('pages_translations')) {
            DB::table('pages_translations')->truncate();
        }

        $this->createPages([
            [
                'name' => 'Homepage',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'hero-banner',
                        'attributes' => [
                            'style' => 'style-1',  // Minimal Hero style
                            'title' => 'Delightful Experience',
                            'subtitle' => 'Fine Dining Excellence',
                            'description' => 'A taste of perfection in every dish - fine dining with a modern twist.',
                            'highlight_text' => 'fine dining with a modern twist',
                            'slider_images' => 'sliders/slider-1.jpg,sliders/slider-2.jpg,sliders/slider-3.jpg',
                            'restaurant_address' => 'Restoria, Arrondissement, Paris 9578',
                            'opening_hours' => 'Daily - 8.00 am to 10.00 pm',
                        ],
                    ],
                    [
                        'name' => 'about-section',
                        'attributes' => [
                            'subtitle' => 'our story',
                            'title' => 'Enjoy Every Moment with Tasty Breakfast, Hearty Mains & Drinks',
                            'title_highlight_1' => 'Breakfast',
                            'title_image_1' => 'resource/tag-img1.png',
                            'title_highlight_2' => 'Mains',
                            'title_image_2' => 'resource/tag-img2.png',
                            'title_highlight_3' => 'Drinks',
                            'title_image_3' => 'resource/tag-img3.png',
                            'description' => 'Experience culinary artistry at its finest where traditional flavors meet modern innovation creating unforgettable dining moments that have delighted our guests and made us the premier destination for food enthusiasts since our establishment.',
                            'highlight_text' => '',
                            'button_label' => 'About us',
                            'button_url' => '/about-us',
                            'image_1' => 'resource/about1.jpg',
                            'image_2' => 'resource/about2.jpg',
                            'image_3' => 'resource/about3.jpg',
                        ],
                    ],
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'style' => 'style-1',  // Card style menu
                            'title' => 'Our Menu',
                            'subtitle' => 'Culinary Excellence',
                            'description' => 'Discover our carefully crafted menu featuring the finest ingredients and exceptional flavors.',
                            'featured_categories' => '1,2,3,4',
                            'button_label' => 'View All Menu',
                            'menu_page_url' => '/menu',
                        ],
                    ],
                    [
                        'name' => 'special-offer',
                        'attributes' => [
                            'style' => 'style-1',  // Standard carousel
                            'title' => 'Special Dishes',
                            'subtitle' => 'Popular',
                            'show_dishes' => 'yes',
                            'limit' => '8',
                            'show_menu_button' => 'yes',
                            'menu_button_text' => 'view menu',
                            'menu_button_url' => '/menu',
                        ],
                    ],
                    [
                        'name' => 'reserve-section',
                        'attributes' => [
                            'style' => 'style-1',  // Split-screen style
                            'title' => 'Book A Table',
                            'subtitle' => 'Online reservation',
                            'booking_text' => 'Booking request',
                            'background_image' => 'resource/reservation-bg.jpg',
                            'video_image' => 'resource/split-sec-img.jpg',
                            'video_url' => 'https://www.youtube.com/watch?v=dZ9O_l1dIzs',
                            'visit_title' => 'visit us',
                            'restaurant_address' => 'Restoria, Arrondissement, Paris 9578',
                            'lunch_time' => '10.00 am – 3:30 pm',
                            'dinner_time' => '08.00 pm – 10:30 pm',
                        ],
                    ],
                    [
                        'name' => 'chef-section',
                        'attributes' => [
                            'title' => 'Mater Chef Lorenzo',
                            'subtitle' => 'meet the chef',
                            'description' => 'A fine dine master chef crafts exquisite cuisine with precision, passion, creativity, and elegance, delivering unforgettable culinary experiences and refined flavors.',
                            'chef_image_1' => 'resource/mainchef1.jpg',
                            'chef_image_2' => 'resource/mainchef2.jpg',
                            'chef_image_3' => 'resource/mainchef3.jpg',
                            'chef_badge' => 'general/chefcap.png',
                            'show_button' => 'yes',
                            'button_text' => 'meet our team',
                            'button_url' => '/our-chefs',
                        ],
                    ],
                    [
                        'name' => 'testimonials-section',
                        'attributes' => [
                            'style' => 'style-1',  // Stats-based layout
                            'title' => 'Happy Testimonials',
                            'subtitle' => 'Reviews',
                            'background_image' => 'resource/testimonial-bg1.jpg',
                            'happy_customers' => '25k+',
                            'happy_customers_label' => 'happy customers',
                            'rating' => '4.9/5',
                            'rating_label' => 'rated on google',
                            'limit' => '6',
                        ],
                    ],
                    [
                        'name' => 'news-section',
                        'attributes' => [
                            'title' => 'Latest Blog Post',
                            'subtitle' => 'recent updates',
                            'limit' => '3',
                            'view_more_text' => 'View All Posts',
                            'view_more_url' => '/blog',
                        ],
                    ],
                    [
                        'name' => 'gallery-section',
                        'attributes' => [
                            'style' => 'style-1',  // Grid layout
                            'title' => 'Gallery',
                            'subtitle' => 'Our Work',
                            'gallery_ids' => '',
                            'limit' => '4',
                            'show_view_more_button' => 'yes',
                            'view_more_text' => 'View All Galleries',
                            'view_more_url' => '/galleries',
                        ],
                    ],
                ]),
                'template' => 'default',
                'metadata' => [
                    'breadcrumb_enabled' => '0',
                    'hideBreadcrumb' => '1',
                ],
            ],

            [
                'name' => 'Home Standard Hero',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'hero-banner',
                        'attributes' => [
                            'style' => 'style-2',
                            'title' => 'Delightful Experience',
                            'description' => 'A taste of perfection in every dish - fine dining with a modern twist.',
                            'highlight_text' => 'fine dining with a modern twist',
                            'slider_images' => 'sliders/slider-5.jpg,sliders/slider-6.jpg,sliders/slider-7.jpg',
                            'book_table_url' => '/reservation',
                            'subtitle_1' => 'Serving Since 1995',
                            'title_1' => 'Delightful Experience',
                            'description_1' => 'A taste of perfection in every dish - fine dining with a modern twist.',
                            'subtitle_2' => 'Delicious Taste in City',
                            'title_2' => 'Taste the Tradition',
                            'description_2' => 'A taste of perfection in every dish - fine dining with a modern twist.',
                            'subtitle_3' => 'Traditional Taste',
                            'title_3' => 'Savor Every Bite',
                            'description_3' => 'A taste of perfection in every dish - fine dining with a modern twist.',
                        ],
                    ],
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'style' => 'style-6',
                            'title' => '',
                            'subtitle' => 'explore our Delicious Selections',
                            'featured_categories' => '1,2,3,4',
                        ],
                    ],
                    [
                        'name' => 'special-offer',
                        'attributes' => [
                            'style' => 'style-2',
                            'title' => 'Special Dishes',
                            'subtitle' => 'Popular',
                            'background_image' => 'resource/image-6.jpg',
                            'dish_ids' => '',
                            'limit' => '8',
                            'show_menu_button' => 'yes',
                            'menu_button_text' => 'View All Menu',
                            'menu_button_url' => '/menu',
                        ],
                    ],
                    [
                        'name' => 'chef-section',
                        'attributes' => [
                            'style' => 'style-2',
                            'chef_name' => 'Chef Lorenzo',
                            'subtitle' => 'Our Chef',
                            'description' => 'A fine dine master chef crafts exquisite cuisine with precision, passion, creativity, and elegance, delivering unforgettable culinary experiences and refined flavors.',
                            'chef_image' => 'resource/chef-thumb.jpg',
                            'background_image' => 'resource/image-5.jpg',
                            'button_label' => 'Meet Our Team',
                            'button_url' => '/our-chefs',
                        ],
                    ],
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'style' => 'style-4',
                            'title' => 'Delicious Menu',
                            'subtitle' => 'Menu',
                            'category_ids' => '1,2,3,4',
                            'limit' => '12',
                            'opening_hours' => 'During winter daily from 7:00 pm to 9:00 pm',
                            'button_label' => 'View All Menu',
                            'button_url' => '/menu',
                        ],
                    ],
                    [
                        'name' => 'why-choose-us',
                        'attributes' => [
                            'title' => 'Why Dine With Us',
                            'subtitle' => 'why choose us',
                            'feature_title_1' => 'Skilled Chef',
                            'feature_image_1' => 'resource/why1.jpg',
                            'feature_title_2' => 'Hygienic Food',
                            'feature_image_2' => 'resource/why2.jpg',
                            'feature_title_3' => 'Fresh Ambience',
                            'feature_image_3' => 'resource/why3.jpg',
                            'feature_title_4' => 'Secret Recipe',
                            'feature_image_4' => 'resource/why4.jpg',
                            'show_statistics' => 'yes',
                            'stat_number_1' => '60',
                            'stat_suffix_1' => 'k+',
                            'stat_title_1' => 'monthly visitors',
                            'stat_description_1' => 'Delighted guests from around the world visit us every month to experience our exceptional cuisine and warm hospitality.',
                            'stat_number_2' => '4.9',
                            'stat_suffix_2' => '/5',
                            'stat_title_2' => 'customer rating',
                            'stat_description_2' => 'Consistently rated excellent by our guests for outstanding food quality, service, and unforgettable dining experiences.',
                            'stat_number_3' => '135',
                            'stat_suffix_3' => '+',
                            'stat_title_3' => 'signature dishes',
                            'stat_description_3' => 'Unique recipes crafted by our master chefs, blending traditional techniques with modern culinary innovation.',
                            'stat_number_4' => '15',
                            'stat_suffix_4' => '+',
                            'stat_title_4' => 'awards & honors',
                            'stat_description_4' => 'Recognized excellence in fine dining, including prestigious culinary awards and industry accolades.',
                        ],
                    ],
                    [
                        'name' => 'reserve-section',
                        'attributes' => [
                            'style' => 'style-2',
                            'title' => 'Book A Table',
                            'subtitle' => 'Online reservation',
                            'booking_text' => 'Booking request',
                            'background_image' => 'resource/reservation-bg.jpg',
                        ],
                    ],
                    [
                        'name' => 'testimonials-section',
                        'attributes' => [
                            'style' => 'style-2',
                            'title' => 'What People Are Saying',
                            'subtitle' => 'Testimonials',
                            'testimonial_ids' => '',
                            'limit' => '6',
                        ],
                    ],
                    [
                        'name' => 'news-section',
                        'attributes' => [
                            'title' => 'Recent Updates',
                            'subtitle' => 'News & Blog',
                            'featured_post_ids' => '',
                            'limit' => '3',
                            'view_more_text' => 'View All Posts',
                            'view_more_url' => '/blog',
                        ],
                    ],
                    [
                        'name' => 'gallery-section',
                        'attributes' => [
                            'title' => 'Gallery',
                            'subtitle' => 'Our Work',
                            'gallery_ids' => '',
                            'limit' => '4',
                            'show_view_more_button' => 'yes',
                            'view_more_text' => 'View All Gallery',
                            'view_more_url' => '/galleries',
                        ],
                    ],
                ]),
                'template' => 'full-width',
                'metadata' => [
                    'breadcrumb_enabled' => '0',
                    'hideBreadcrumb' => '1',
                    'seo_meta' => [
                        'seo_title' => 'Home Standard Hero - Restaurant Theme',
                        'seo_description' => 'Welcome to Restoria with our standard hero homepage featuring slider and complete restaurant features',
                    ],
                ],
            ],

            [
                'name' => 'Home Video Hero',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'hero-banner',
                        'attributes' => [
                            'title' => 'Where\nTaste Meets\nelegance',
                            'highlight_text' => 'elegance',
                            'style' => 'style-3',
                            'video_url' => 'videos/bg-video.mp4',
                            'book_table_url' => '/reservation',
                        ],
                    ],
                    [
                        'name' => 'special-offer',
                        'attributes' => [
                            'style' => 'style-3',
                            'title' => 'Delicious Selections',
                            'background_text' => 'our menu',
                            'badge_image' => null,
                            'display_mode' => 'categories',
                            'category_ids' => '1,2,3',
                            'limit' => '6',
                        ],
                    ],
                    [
                        'name' => 'about-section',
                        'attributes' => [
                            'style' => 'style-2',
                            'subtitle' => 'our story',
                            'title' => 'Enjoy Every Moment with Tasty Breakfast, Hearty Mains & Drinks',
                            'title_highlight_1' => 'Breakfast',
                            'title_image_1' => 'resource/tag-img1.png',
                            'title_highlight_2' => 'Mains',
                            'title_image_2' => 'resource/tag-img2.png',
                            'title_highlight_3' => 'Drinks',
                            'title_image_3' => 'resource/tag-img3.png',
                            'description' => 'Welcome to Restoria, where culinary excellence meets warm hospitality. Our passionate chefs craft each dish with locally sourced ingredients and time-honored recipes passed down through generations. From hearty breakfast classics to innovative dinner creations, every meal is a celebration of flavor and tradition that brings people together around the table.',
                            'side_image' => 'general/sideimg-food.png',
                            'feature_1_icon' => 'general/hygienic.png',
                            'feature_1_title' => "Hygienic\nFood",
                            'feature_1_description' => 'We maintain the highest standards of cleanliness and food safety, ensuring every dish is prepared in a sanitized environment with fresh, quality ingredients.',
                            'feature_2_icon' => 'general/ambiance.png',
                            'feature_2_title' => "Fresh\nAmbience",
                            'feature_2_description' => 'Our elegant dining space offers a perfect blend of comfort and sophistication, creating an inviting atmosphere for memorable dining experiences.',
                            'booking_title' => 'Booking:',
                            'button_label' => 'book a table',
                            'button_url' => '/reservation',
                            'image_1' => 'resource/about1.jpg',
                            'show_intro_video' => 'yes',
                            'intro_video_url' => 'https://www.youtube.com/watch?v=dZ9O_l1dIzs',
                            'intro_background_image' => 'resource/video-bg.jpg',
                            'intro_animation_image' => 'resource/abt-dish.png',
                        ],
                    ],
                    [
                        'name' => 'chef-section',
                        'attributes' => [
                            'title' => 'Chef Irina Tufuli',
                            'subtitle' => 'About Chef',
                            'description' => 'Michelin-starred chef Irina Tufuli brings over 20 years of culinary excellence to Restoria. Trained in the finest kitchens of Rome and Paris, she combines traditional techniques with innovative flavors to create unforgettable dining experiences.',
                            'chef_image_1' => 'resource/mainchef1.jpg',
                            'chef_image_2' => 'resource/mainchef2.jpg',
                            'chef_image_3' => 'resource/mainchef3.jpg',
                            'chef_badge' => 'general/chefcap.png',
                            'show_button' => 'yes',
                            'button_text' => 'Discover More',
                            'button_url' => '/about-us',
                        ],
                    ],
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'style' => 'style-4',  // Tab style menu
                            'title' => 'Delicious Menu',
                            'subtitle' => '',
                            'category_ids' => '1,2,3,4',
                            'limit' => '12',
                        ],
                    ],
                    [
                        'name' => 'services-section',
                        'attributes' => [
                            'title' => 'Perfect Spaces for<br>Every Occasion',
                            'subtitle' => 'our services',
                            'service_1_icon' => 'general/s-icon-1.png',
                            'service_1_title' => "Party &\nCelebrations",
                            'service_1_description' => 'Transform your special moments into unforgettable memories with our elegant party spaces and exceptional catering services tailored to your celebration needs.',
                            'service_2_icon' => 'general/s-icon-2.png',
                            'service_2_title' => "Luxury\nFine Dining",
                            'service_2_description' => 'Experience culinary excellence in our sophisticated dining room where every meal becomes a journey through extraordinary flavors and impeccable service.',
                            'service_3_icon' => 'general/s-icon-3.png',
                            'service_3_title' => "Banquet\nHall",
                            'service_3_description' => 'Host your grand events in our spacious banquet hall, perfectly equipped for weddings, corporate gatherings, and large celebrations with customizable layouts.',
                            'service_4_icon' => 'general/s-icon-4.png',
                            'service_4_title' => "Outdoor\nCatering",
                            'service_4_description' => 'Bring our exceptional cuisine to your chosen venue with our professional outdoor catering service, ensuring your event is memorable wherever you celebrate.',
                            'center_image' => 'resource/service-image.png',
                        ],
                    ],
                    [
                        'name' => 'testimonials-section',
                        'attributes' => [
                            'style' => 'style-3',  // Two-column with background
                            'title' => 'Happy Testimonials',
                            'subtitle' => 'Reviews',
                            'background_image' => 'resource/testimonial-bg2.jpg',
                            'testimonial_ids' => '',
                            'limit' => '6',
                        ],
                    ],
                    [
                        'name' => 'reserve-section',
                        'attributes' => [
                            'style' => 'style-2',  // Centered with background
                            'title' => 'For Online Reservation',
                            'subtitle' => 'Book A Table',
                            'booking_text' => 'Booking request',
                            'background_image' => 'resource/reservation-bg.jpg',
                        ],
                    ],
                    [
                        'name' => 'gallery-section',
                        'attributes' => [
                            'style' => 'style-2',  // Carousel gallery
                            'title' => 'Restoria Gallery',
                            'subtitle' => 'Gallery',
                            'gallery_ids' => '',
                            'limit' => '8',
                            'show_view_more_button' => 'no',
                        ],
                    ],
                    [
                        'name' => 'news-section',
                        'attributes' => [
                            'title' => 'Our Latest News & Blog',
                            'subtitle' => 'News & Blog',
                            'featured_post_ids' => '',
                            'limit' => '3',
                            'view_more_text' => 'View All Blog',
                            'view_more_url' => '/blog',
                        ],
                    ],
                ]),
                'template' => 'full-width',
                'metadata' => [
                    'breadcrumb_enabled' => '0',
                    'hideBreadcrumb' => '1',
                    'seo_meta' => [
                        'seo_title' => 'Home Video Hero - Restaurant Theme',
                        'seo_description' => 'Experience the elegance of Restoria with our video hero homepage featuring immersive video backgrounds',
                    ],
                ],
            ],

            [
                'name' => 'Home Category Hero',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'hero-banner',
                        'attributes' => [
                            'style' => 'style-4',
                            'category_ids' => '1,2,3',
                            'book_table_url' => '/reservation',
                            'hero_image_1' => 'resource/about1.jpg',
                            'hero_title_1' => 'Appetizers',
                            'hero_link_1' => '/menu',
                            'hero_image_2' => 'resource/about2.jpg',
                            'hero_title_2' => 'Main Dishes',
                            'hero_link_2' => '/menu',
                            'hero_image_3' => 'resource/about3.jpg',
                            'hero_title_3' => 'Drinks',
                            'hero_link_3' => '/menu',
                        ],
                    ],
                    [
                        'name' => 'about-section',
                        'attributes' => [
                            'subtitle' => 'Our Story',
                            'title' => 'Enjoy Every Moment with Tasty Breakfast, Hearty Mains & Drinks',
                            'title_highlight_1' => 'Breakfast',
                            'title_image_1' => 'resource/tag-img1.png',
                            'title_highlight_2' => 'Mains',
                            'title_image_2' => 'resource/tag-img2.png',
                            'title_highlight_3' => 'Drinks',
                            'title_image_3' => 'resource/tag-img3.png',
                            'description' => 'Experience culinary artistry at its finest where traditional flavors meet modern innovation creating unforgettable dining moments that have delighted our guests and made us the premier destination for food enthusiasts since our establishment.',
                            'button_label' => 'About Us',
                            'button_url' => '/about-us',
                            'image_1' => 'resource/about1.jpg',
                            'image_2' => 'resource/about2.jpg',
                            'image_3' => 'resource/about3.jpg',
                        ],
                    ],
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'title' => 'Our Menu',
                            'subtitle' => '',
                            'category_ids' => '1,2,3',
                            'style' => 'style-1',
                            'limit' => '12',
                        ],
                    ],
                    [
                        'name' => 'special-offer',
                        'attributes' => [
                            'title' => 'Special Dishes',
                            'subtitle' => 'Popular',
                            'style' => 'style-1',
                            'dish_ids' => '',
                            'limit' => '8',
                            'show_menu_button' => 'yes',
                            'menu_button_text' => 'View All Menu',
                            'menu_button_url' => '/menu',
                        ],
                    ],
                    [
                        'name' => 'reserve-section',
                        'attributes' => [
                            'style' => 'style-1',  // Split-screen style
                            'title' => 'Book A Table',
                            'subtitle' => 'Online reservation',
                            'booking_text' => 'Booking request',
                            'background_image' => 'resource/reservation-bg.jpg',
                            'video_image' => 'resource/split-sec-img.jpg',
                            'video_url' => 'https://www.youtube.com/watch?v=dZ9O_l1dIzs',
                            'visit_title' => 'visit us',
                            'restaurant_address' => 'Restoria, Arrondissement, Paris 9578',
                            'lunch_time' => '10.00 am – 3:30 pm',
                            'dinner_time' => '08.00 pm – 10:30 pm',
                        ],
                    ],
                    [
                        'name' => 'chef-section',
                        'attributes' => [
                            'title' => 'Chef Irina Tufuli',
                            'subtitle' => 'About Chef',
                            'description' => 'Michelin-starred chef Irina Tufuli brings over 20 years of culinary excellence to Restoria. Trained in the finest kitchens of Rome and Paris, she combines traditional techniques with innovative flavors to create unforgettable dining experiences.',
                            'chef_image_1' => 'resource/mainchef1.jpg',
                            'chef_image_2' => 'resource/mainchef2.jpg',
                            'chef_image_3' => 'resource/mainchef3.jpg',
                            'chef_badge' => 'general/chefcap.png',
                            'show_button' => 'yes',
                            'button_text' => 'Discover More',
                            'button_url' => '/about-us',
                        ],
                    ],
                    [
                        'name' => 'testimonials-section',
                        'attributes' => [
                            'style' => 'style-1',  // Stats-based layout
                            'title' => 'Happy Testimonials',
                            'subtitle' => 'Reviews',
                            'background_image' => 'resource/testimonial-bg1.jpg',
                            'happy_customers' => '25k+',
                            'happy_customers_label' => 'happy customers',
                            'rating' => '4.9/5',
                            'rating_label' => 'rated on google',
                            'limit' => '6',
                        ],
                    ],
                    [
                        'name' => 'news-section',
                        'attributes' => [
                            'title' => 'Our Latest News & Blog',
                            'subtitle' => 'News & Blog',
                            'featured_post_ids' => '',
                            'limit' => '3',
                            'view_more_text' => 'View All Blog',
                            'view_more_url' => '/blog',
                        ],
                    ],
                    [
                        'name' => 'gallery-section',
                        'attributes' => [
                            'style' => 'style-1',  // Grid layout
                            'title' => 'Gallery',
                            'subtitle' => 'Our Work',
                            'gallery_ids' => '',
                            'limit' => '8',
                            'show_view_more_button' => 'yes',
                            'view_more_text' => 'View All Gallery',
                            'view_more_url' => '/galleries',
                        ],
                    ],
                ]),
                'template' => 'full-width',
                'metadata' => [
                    'breadcrumb_enabled' => '0',
                    'hideBreadcrumb' => '1',
                    'seo_meta' => [
                        'seo_title' => 'Home Category Hero - Restaurant Theme',
                        'seo_description' => 'Discover Restoria with our category hero homepage featuring dynamic menu categories',
                    ],
                ],
            ],

            [
                'name' => 'Home Rolling Images Hero',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'hero-banner',
                        'attributes' => [
                            'style' => 'style-5',
                            'title' => 'Delightful Experience',
                            'description' => 'A taste of perfection in every dish - fine dining with a modern twist.',
                            'highlight_text' => 'fine dining with a modern twist',
                            'button_label' => 'view menu',
                            'button_url' => '/menu',
                            'rolling_image_1' => 'resource/about1.jpg',
                            'rolling_image_2' => 'resource/about2.jpg',
                            'rolling_image_3' => 'resource/about3.jpg',
                            'rolling_image_4' => 'resource/mainchef1.jpg',
                            'rolling_image_5' => 'resource/mainchef2.jpg',
                            'rolling_image_6' => 'resource/mainchef3.jpg',
                        ],
                    ],
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'title' => 'Delicious Menu',
                            'subtitle' => '',
                            'style' => 'style-4',
                            'category_ids' => '1,2,3,4',
                            'limit' => '12',
                        ],
                    ],
                    [
                        'name' => 'reserve-section',
                        'attributes' => [
                            'style' => 'style-2',  // Centered with background
                            'title' => 'For Online Reservation',
                            'subtitle' => 'Book A Table',
                            'booking_text' => 'Booking request',
                            'background_image' => 'resource/reservation-bg.jpg',
                        ],
                    ],
                    [
                        'name' => 'about-section',
                        'attributes' => [
                            'subtitle' => 'Our Story',
                            'title' => 'Experience Authentic Italian Flavors and Timeless Culinary Traditions',
                            'description' => 'Founded in 1985, Restoria has been serving authentic Italian cuisine to food lovers for over three decades. Our passion for traditional recipes and fresh ingredients continues to guide our culinary journey.',
                            'button_label' => 'Discover More',
                            'button_url' => '/about-us',
                            'image_1' => 'resource/split-sec-img.jpg',
                            'image_2' => 'resource/about1.jpg',
                            'image_3' => 'resource/about2.jpg',
                        ],
                    ],
                    [
                        'name' => 'special-offer',
                        'attributes' => [
                            'style' => 'style-1',  // Standard carousel
                            'title' => 'Special Dishes',
                            'subtitle' => 'Popular',
                            'dish_ids' => '',
                            'limit' => '8',
                            'show_menu_button' => 'yes',
                            'menu_button_text' => 'View All Menu',
                            'menu_button_url' => '/menu',
                        ],
                    ],
                    [
                        'name' => 'testimonials-section',
                        'attributes' => [
                            'style' => 'style-1',  // Stats-based layout
                            'title' => 'Happy Testimonials',
                            'subtitle' => 'Reviews',
                            'background_image' => 'resource/testimonial-bg1.jpg',
                            'happy_customers' => '25k+',
                            'happy_customers_label' => 'happy customers',
                            'rating' => '4.9/5',
                            'rating_label' => 'rated on google',
                            'limit' => '6',
                        ],
                    ],
                    [
                        'name' => 'news-section',
                        'attributes' => [
                            'title' => 'Our Latest News & Blog',
                            'subtitle' => 'News & Blog',
                            'featured_post_ids' => '',
                            'limit' => '3',
                            'view_more_text' => 'View All Blog',
                            'view_more_url' => '/blog',
                        ],
                    ],
                    [
                        'name' => 'gallery-section',
                        'attributes' => [
                            'style' => 'style-1',  // Grid layout
                            'title' => 'Gallery',
                            'subtitle' => 'Our Work',
                            'gallery_ids' => '',
                            'limit' => '8',
                            'show_view_more_button' => 'yes',
                            'view_more_text' => 'View All Gallery',
                            'view_more_url' => '/galleries',
                        ],
                    ],
                ]),
                'template' => 'full-width',
                'metadata' => [
                    'breadcrumb_enabled' => '0',
                    'hideBreadcrumb' => '1',
                ],
            ],

            [
                'name' => 'About Us',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'hero-banner',
                        'attributes' => [
                            'title' => 'About Restoria',
                            'subtitle' => 'Our Story',
                            'description' => 'Discover the passion and dedication behind our culinary excellence.',
                            'slider_images' => 'resource/about1.jpg',
                            'restaurant_address' => 'Restoria, Arrondissement, Paris 9578',
                            'opening_hours' => 'Daily - 8.00 am to 10.00 pm',
                        ],
                    ],
                    [
                        'name' => 'about-section',
                        'attributes' => [
                            'subtitle' => 'our journey',
                            'title' => 'Crafting Memorable Dining Experiences Since 1995',
                            'title_highlight_1' => 'Dining Experiences',
                            'description' => 'Founded with a passion for exceptional cuisine, Restoria has been serving exquisite dishes crafted from the finest ingredients. Our commitment to culinary excellence and warm hospitality has made us a beloved destination for food enthusiasts from around the world.',
                            'highlight_text' => 'culinary excellence',
                            'button_label' => 'Our Menu',
                            'button_url' => '/menu',
                            'image_1' => 'resource/about1.jpg',
                            'image_2' => 'resource/about2.jpg',
                            'image_3' => 'resource/about3.jpg',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Menu',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'title' => 'Our Complete Menu',
                            'subtitle' => 'Culinary Delights',
                            'description' => 'Explore our full range of appetizers, main courses, desserts, and beverages.',
                            'button_label' => 'Make Reservation',
                            'menu_page_url' => '/reservation',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Contact',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'contact-section',
                        'attributes' => [
                            'title' => 'Get In Touch',
                            'subtitle' => 'Contact Us',
                            'contact_subtitle' => 'contact us',
                            'location_title' => 'Restaurant',
                            'location_address' => 'Restoria, Arrondissement, Paris 9578',
                            'phone' => '+1 123 456 7890',
                            'email' => 'booking@restaurant.com',
                            'hours_title' => 'Hours',
                            'lunch_hours' => '10.00 am – 3:30 pm',
                            'dinner_hours' => '08.00 pm – 10:30 pm',
                            'background_image' => 'resource/reservation-bg.jpg',
                        ],
                    ],
                    [
                        'name' => 'google-map',
                        'attributes' => [
                            'height' => '500',
                        ],
                        'content' => 'Restoria, Arrondissement, Paris 9578',
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Privacy Policy',
                'content' => '<h2>Privacy Policy</h2>
<p>Your privacy is important to us. It is Restoria\'s policy to respect your privacy regarding any information we may collect from you across our website.</p>

<h3>Information We Collect</h3>
<p>We only ask for personal information when we truly need it to provide a service to you. We collect it by fair and lawful means, with your knowledge and consent.</p>

<h3>How We Use Information</h3>
<p>We use the information we collect in various ways, including to:</p>
<ul>
<li>Provide, operate, and maintain our website</li>
<li>Improve, personalize, and expand our website</li>
<li>Understand and analyze how you use our website</li>
<li>Develop new products, services, features, and functionality</li>
</ul>
<br />
<h3>Data Security</h3>
<p>We only retain collected information for as long as necessary to provide you with your requested service. What data we store, we\'ll protect within commercially acceptable means to prevent loss and theft, as well as unauthorized access, disclosure, copying, use or modification.</p>

<h3>Contact Us</h3>
<p>If you have any questions about this Privacy Policy, please contact us.</p>',
                'template' => 'single-content',
            ],

            [
                'name' => 'Terms of Service',
                'content' => '<h2>Terms of Service</h2>

<h3>1. Terms</h3>
<p>By accessing this website, you are agreeing to be bound by these Terms of Service, all applicable laws and regulations, and agree that you are responsible for compliance with any applicable local laws.</p>

<h3>2. Use License</h3>
<p>Permission is granted to temporarily download one copy of the materials (information or software) on Restoria\'s website for personal, non-commercial transitory viewing only.</p>

<h3>3. Disclaimer</h3>
<p>The materials on Restoria\'s website are provided on an \'as is\' basis. Restoria makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties including, without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.</p>

<h3>4. Limitations</h3>
<p>In no event shall Restoria or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on Restoria\'s website.</p>

<h3>5. Modifications</h3>
<p>Restoria may revise these terms of service for its website at any time without notice. By using this website, you are agreeing to be bound by the then current version of these terms of service.</p>',
                'template' => 'single-content',
            ],

            [
                'name' => 'Blog',
                'template' => 'default',
            ],

            [
                'name' => 'Testimonials',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'testimonials-section',
                        'attributes' => [
                            'title' => 'What Our Customers Say',
                            'subtitle' => 'Testimonials',
                            'background_image' => 'resource/testimonial-bg1.jpg',
                            'happy_customers' => '25k+',
                            'happy_customers_label' => 'happy customers',
                            'rating' => '4.9/5',
                            'rating_label' => 'rated on google',
                            'limit' => '12',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Our Chefs',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'chef-section',
                        'attributes' => [
                            'title' => 'Meet Our Talented Chefs',
                            'subtitle' => 'Our Team',
                            'description' => 'Our expert chefs bring years of culinary experience and passion to every dish they create.',
                            'chef_image_1' => 'resource/mainchef1.jpg',
                            'chef_image_2' => 'resource/mainchef2.jpg',
                            'chef_image_3' => 'resource/mainchef3.jpg',
                            'chef_badge' => 'general/chefcap.png',
                            'show_button' => 'no',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            // Menu Style Variations
            [
                'name' => 'Menu Style 1',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'style' => 'style-1',
                            'title' => 'Our Menu - Grid Layout',
                            'subtitle' => 'Style 1',
                            'description' => 'Browse our menu in a clean grid layout with images and descriptions.',
                            'featured_categories' => '1,2,3,4',
                            'button_label' => 'Make Reservation',
                            'menu_page_url' => '/reservation',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Menu Style 2',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'style' => 'style-2',
                            'title' => 'Our Menu - List Layout',
                            'subtitle' => 'Style 2',
                            'description' => 'Classic menu presentation with detailed descriptions and pricing.',
                            'featured_categories' => '1,2,3,4',
                            'button_label' => 'Make Reservation',
                            'menu_page_url' => '/reservation',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Menu Style 3',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'style' => 'style-3',
                            'title' => 'Our Menu - Compact Layout',
                            'subtitle' => 'Style 3',
                            'description' => 'Space-efficient menu display with all essential information.',
                            'featured_categories' => '1,2,3,4',
                            'button_label' => 'Make Reservation',
                            'menu_page_url' => '/reservation',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Menu Style 4',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'style' => 'style-4',
                            'title' => 'Our Menu - Elegant Layout',
                            'subtitle' => 'Style 4',
                            'description' => 'Sophisticated menu presentation with emphasis on visual appeal.',
                            'featured_categories' => '1,2,3,4',
                            'button_label' => 'Make Reservation',
                            'menu_page_url' => '/reservation',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Menu Style 5',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'style' => 'style-5',
                            'title' => 'Our Menu - Modern Layout',
                            'subtitle' => 'Style 5',
                            'description' => 'Contemporary menu design with a focus on minimalism and clarity.',
                            'featured_categories' => '1,2,3,4',
                            'button_label' => 'Make Reservation',
                            'menu_page_url' => '/reservation',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Menu Style 6',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'restaurant-menu',
                        'attributes' => [
                            'style' => 'style-6',
                            'title' => 'Our Menu - Premium Layout',
                            'subtitle' => 'Style 6',
                            'description' => 'Premium menu presentation with sophisticated design and enhanced visual elements.',
                            'featured_categories' => '1,2,3,4',
                            'button_label' => 'Make Reservation',
                            'menu_page_url' => '/reservation',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            // Reservation Style Variations
            [
                'name' => 'Reservation',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'reserve-section',
                        'attributes' => [
                            'style' => 'style-1',
                            'title' => 'Book Your Table',
                            'subtitle' => 'Online Reservation',
                            'booking_text' => 'For booking request',
                            'background_image' => 'resource/reservation-bg.jpg',
                            'video_image' => 'resource/split-sec-img.jpg',
                            'video_url' => 'https://www.youtube.com/watch?v=dZ9O_l1dIzs',
                            'visit_title' => 'Visit Us',
                            'restaurant_address' => 'Restoria, Arrondissement, Paris 9578',
                            'lunch_time' => '10.00 am – 3:30 pm',
                            'dinner_time' => '08.00 pm – 10:30 pm',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Reservation Style 2',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'reserve-section',
                        'attributes' => [
                            'style' => 'style-2',
                            'title' => 'Table Booking',
                            'subtitle' => 'Reserve Now',
                            'booking_text' => 'Call for reservation',
                            'background_image' => 'resource/testimonial-bg2.jpg',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],

            [
                'name' => 'Reservation Style 3',
                'content' => $this->generateShortcodeContent([
                    [
                        'name' => 'reserve-section',
                        'attributes' => [
                            'style' => 'style-3',
                            'title' => 'Make a Reservation',
                            'subtitle' => 'Book Online',
                            'description' => 'Reserve your table for an unforgettable dining experience.',
                            'image_1' => 'resource/about1.jpg',
                            'image_2' => 'resource/about2.jpg',
                        ],
                    ],
                ]),
                'template' => 'default',
            ],
        ]);

        $this->seedPageTranslations(['ar', 'vi', 'fr', 'id', 'tr']);
    }

    protected function generateShortcodeContent(array $shortcodes): string
    {
        $content = [];

        foreach ($shortcodes as $shortcode) {
            $attributes = [];
            foreach ($shortcode['attributes'] as $key => $value) {
                $attributes[] = $key . '="' . $value . '"';
            }

            $content[] = '[' . $shortcode['name'] . ' ' . implode(' ', $attributes) . '][/' . $shortcode['name'] . ']';
        }

        return implode("\n\n", $content);
    }
}
