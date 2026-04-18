<?php

use Botble\Base\Forms\FieldOptions\MediaImageFieldOption;
use Botble\Base\Forms\FieldOptions\MediaImagesFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\FieldOptions\TextareaFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\FieldOptions\UiSelectorFieldOption;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\MediaImagesField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\Fields\UiSelectorField;
use Botble\Restaurant\Models\MenuCategory;
use Botble\Shortcode\Compilers\Shortcode as ShortcodeCompiler;
use Botble\Shortcode\Facades\Shortcode;
use Botble\Theme\Facades\Theme;
use Botble\Theme\Supports\ThemeSupport;
use Theme\Restoria\Forms\ShortcodeForm;

app()->booted(function (): void {
    ThemeSupport::registerYoutubeShortcode();
    ThemeSupport::registerGoogleMapsShortcode();

    Shortcode::register(
        'hero-banner',
        __('Hero Banner'),
        __('Display hero banner with slider and content'),
        function (ShortcodeCompiler $shortcode) {
            return Theme::partial('shortcodes.hero-banner.index', compact('shortcode'));
        }
    );

    Shortcode::setAdminConfig('hero-banner', function (array $attributes) {
        $form = ShortcodeForm::createFromArray($attributes)
            ->withLazyLoading()
            ->add(
                'style',
                UiSelectorField::class,
                UiSelectorFieldOption::make()
                    ->label(__('Style'))
                    ->defaultValue($attributes['style'] ?? 'style-1')
                    ->numberItemsPerRow(1)
                    ->withoutAspectRatio()
                    ->choices([
                        'style-1' => [
                            'label' => __('Style 1 - Minimal Hero'),
                            'image' => Theme::asset()->url('images/shortcodes/hero-banner/style-1.png'),
                        ],
                        'style-2' => [
                            'label' => __('Style 2 - Standard Hero with Slider'),
                            'image' => Theme::asset()->url('images/shortcodes/hero-banner/style-2.png'),
                        ],
                        'style-3' => [
                            'label' => __('Style 3 - Video Hero'),
                            'image' => Theme::asset()->url('images/shortcodes/hero-banner/style-3.png'),
                        ],
                        'style-4' => [
                            'label' => __('Style 4 - Category Hero'),
                            'image' => Theme::asset()->url('images/shortcodes/hero-banner/style-4.png'),
                        ],
                        'style-5' => [
                            'label' => __('Style 5 - Rolling Images Hero'),
                            'image' => Theme::asset()->url('images/shortcodes/hero-banner/style-5.png'),
                        ],
                    ])
            )
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Delightful Experience')
            )
            ->add(
                'description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Description'))
                    ->rows(3)
            )
            ->add(
                'highlight_text',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Highlight Text'))
                    ->helperText(__('Text within the description that should be highlighted in theme color'))
                    ->placeholder('fine dining with a modern twist')
            )
            ->add(
                'slider_images',
                MediaImagesField::class,
                MediaImagesFieldOption::make()
                    ->label(__('Slider Images'))
                    ->helperText(__('Select multiple images for the slider'))
                    ->selected(
                        ! empty($attributes['slider_images'])
                            ? array_map('trim', explode(',', $attributes['slider_images']))
                            : []
                    )
            )
            ->add(
                'restaurant_address',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Restaurant Address'))
            )
            ->add(
                'opening_hours',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Opening Hours'))
                    ->placeholder('Daily - 8.00 am to 10.00 pm')
            )
            ->add(
                'book_table_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Book Table URL'))
                    ->placeholder('/book-table')
                    ->helperText(__('Used in Style 2'))
            )
            ->add(
                'subtitle_1',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Slide 1 Subtitle'))
                    ->defaultValue('Serving Since 1995')
                    ->helperText(__('For Style 2 - Slider'))
            )
            ->add(
                'title_1',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Slide 1 Title'))
                    ->defaultValue('Delightful Experience')
                    ->helperText(__('For Style 2 - Slider'))
            )
            ->add(
                'description_1',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Slide 1 Description'))
                    ->defaultValue('A taste of perfection in every dish - fine dining with a modern twist.')
                    ->helperText(__('For Style 2 - Slider'))
                    ->rows(2)
            )
            ->add(
                'subtitle_2',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Slide 2 Subtitle'))
                    ->defaultValue('Delicious Taste in City')
                    ->helperText(__('For Style 2 - Slider'))
            )
            ->add(
                'title_2',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Slide 2 Title'))
                    ->defaultValue('Taste the Tradition')
                    ->helperText(__('For Style 2 - Slider'))
            )
            ->add(
                'description_2',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Slide 2 Description'))
                    ->defaultValue('A taste of perfection in every dish - fine dining with a modern twist.')
                    ->helperText(__('For Style 2 - Slider'))
                    ->rows(2)
            )
            ->add(
                'subtitle_3',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Slide 3 Subtitle'))
                    ->defaultValue('Traditional Taste')
                    ->helperText(__('For Style 2 - Slider'))
            )
            ->add(
                'title_3',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Slide 3 Title'))
                    ->defaultValue('Savor Every Bite')
                    ->helperText(__('For Style 2 - Slider'))
            )
            ->add(
                'description_3',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Slide 3 Description'))
                    ->defaultValue('A taste of perfection in every dish - fine dining with a modern twist.')
                    ->helperText(__('For Style 2 - Slider'))
                    ->rows(2)
            )
            ->add(
                'video_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Video File URL'))
                    ->helperText(__('For Style 3 - Video Hero. Enter video URL (can be hosted on another site or media library URL)'))
                    ->placeholder('https://example.com/video.mp4')
            )
            ->add(
                'category_ids',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Categories'))
                    ->choices(
                        is_plugin_active('restaurant') ? MenuCategory::query()
                            ->wherePublished()
                            ->oldest('order')
                            ->pluck('name', 'id')
                            ->all() : []
                    )
                    ->multiple()
                    ->searchable()
                    ->helperText(__('For Style 4 - Category Hero. Select categories to display'))
                    ->selected(Shortcode::fields()->parseIds($attributes['category_ids'] ?? ''))
            )
            ->add(
                'hero_image_1',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Hero Image 1'))
                    ->helperText(__('For Style 4 - If no categories selected'))
                    ->value($attributes['hero_image_1'] ?? '')
            )
            ->add(
                'hero_title_1',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Hero Title 1'))
                    ->defaultValue('Appetizers')
                    ->helperText(__('For Style 4 - If no categories selected'))
            )
            ->add(
                'hero_link_1',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Hero Link 1'))
                    ->defaultValue('/menu')
                    ->helperText(__('For Style 4 - If no categories selected'))
            )
            ->add(
                'hero_image_2',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Hero Image 2'))
                    ->helperText(__('For Style 4 - If no categories selected'))
                    ->value($attributes['hero_image_2'] ?? '')
            )
            ->add(
                'hero_title_2',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Hero Title 2'))
                    ->defaultValue('Main Dishes')
                    ->helperText(__('For Style 4 - If no categories selected'))
            )
            ->add(
                'hero_link_2',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Hero Link 2'))
                    ->defaultValue('/menu')
                    ->helperText(__('For Style 4 - If no categories selected'))
            )
            ->add(
                'hero_image_3',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Hero Image 3'))
                    ->helperText(__('For Style 4 - If no categories selected'))
                    ->value($attributes['hero_image_3'] ?? '')
            )
            ->add(
                'hero_title_3',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Hero Title 3'))
                    ->defaultValue('Drinks')
                    ->helperText(__('For Style 4 - If no categories selected'))
            )
            ->add(
                'hero_link_3',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Hero Link 3'))
                    ->defaultValue('/menu')
                    ->helperText(__('For Style 4 - If no categories selected'))
            );

        // Add rolling image fields for style-5
        for ($i = 1; $i <= 6; $i++) {
            $form->add(
                "rolling_image_{$i}",
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Rolling Image :number', ['number' => $i]))
                    ->helperText(__('For Style 5 - Rolling Images Hero'))
                    ->value($attributes["rolling_image_{$i}"] ?? '')
            );
        }

        // Add button fields for style-5
        $form->add(
            'button_label',
            TextField::class,
            TextFieldOption::make()
                ->label(__('Button Label'))
                ->placeholder(__('View Menu'))
                ->helperText(__('For Style 5 - Button text'))
        )
            ->add(
                'button_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Button URL'))
                    ->placeholder('/menu')
                    ->helperText(__('For Style 5 - Button link'))
            );

        return $form;
    });

    Shortcode::register(
        'about-section',
        __('About Section'),
        __('Restaurant about section'),
        function (ShortcodeCompiler $shortcode) {
            return Theme::partial('shortcodes.about-section.index', compact('shortcode'));
        }
    );

    Shortcode::setAdminConfig('about-section', function (array $attributes) {
        return ShortcodeForm::createFromArray($attributes)
            ->withLazyLoading()
            ->add(
                'style',
                UiSelectorField::class,
                UiSelectorFieldOption::make()
                    ->label(__('Style'))
                    ->defaultValue($attributes['style'] ?? 'style-1')
                    ->numberItemsPerRow(1)
                    ->withoutAspectRatio()
                    ->choices([
                        'style-1' => [
                            'label' => __('Style 1 - Floating Images'),
                            'image' => Theme::asset()->url('images/shortcodes/about-section/style-1.png'),
                        ],
                        'style-2' => [
                            'label' => __('Style 2 - Story Section'),
                            'image' => Theme::asset()->url('images/shortcodes/about-section/style-2.png'),
                        ],
                    ])
            )
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Exceptional culinary experience in our restaurant')
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('about restoria')
            )
            ->add(
                'description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Description'))
                    ->rows(4)
            )
            ->add(
                'highlight_text',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Highlight Text'))
                    ->helperText(__('Text within the description that should be highlighted in theme color'))
            )
            ->add(
                'title_highlight_1',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title Highlight 1'))
                    ->helperText(__('First text to highlight in title'))
            )
            ->add(
                'title_image_1',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Title Image 1'))
                    ->helperText(__('Optional image for first highlight'))
                    ->value($attributes['title_image_1'] ?? '')
            )
            ->add(
                'title_highlight_2',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title Highlight 2'))
                    ->helperText(__('Second text to highlight in title'))
            )
            ->add(
                'title_image_2',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Title Image 2'))
                    ->helperText(__('Optional image for second highlight'))
                    ->value($attributes['title_image_2'] ?? '')
            )
            ->add(
                'title_highlight_3',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title Highlight 3'))
                    ->helperText(__('Third text to highlight in title'))
            )
            ->add(
                'title_image_3',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Title Image 3'))
                    ->helperText(__('Optional image for third highlight'))
                    ->value($attributes['title_image_3'] ?? '')
            )
            ->add(
                'opening_hours',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Opening Hours'))
                    ->placeholder('Mon - Fri : 8.00am to 10.00pm')
            )
            ->add(
                'saturday_hours',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Saturday Hours'))
                    ->placeholder('Sat : 10.00am to 11.00pm')
            )
            ->add(
                'sunday_hours',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Sunday Hours'))
                    ->placeholder('Sun : 6.00am to 8.00pm')
            )
            ->add(
                'image_1',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Image 1'))
                    ->value($attributes['image_1'] ?? '')
            )
            ->add(
                'image_2',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Image 2'))
                    ->value($attributes['image_2'] ?? '')
            )
            ->add(
                'image_3',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Image 3'))
                    ->value($attributes['image_3'] ?? '')
            )
            ->add(
                'button_label',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Button Label'))
                    ->placeholder(__('About Us'))
            )
            ->add(
                'button_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Button URL'))
                    ->placeholder('/about-us')
            )
            ->add(
                'side_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Side Decorative Image'))
                    ->helperText(__('For Style 2 - Side decoration image'))
                    ->value($attributes['side_image'] ?? '')
            )
            ->add(
                'feature_1_icon',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Feature 1 Icon'))
                    ->helperText(__('For Style 2 - First feature icon'))
                    ->value($attributes['feature_1_icon'] ?? '')
            )
            ->add(
                'feature_1_title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Feature 1 Title'))
                    ->helperText(__('For Style 2 - Use line break for multi-line'))
                    ->placeholder('Hygienic
Food')
            )
            ->add(
                'feature_1_description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Feature 1 Description'))
                    ->helperText(__('For Style 2'))
                    ->rows(2)
            )
            ->add(
                'feature_2_icon',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Feature 2 Icon'))
                    ->helperText(__('For Style 2 - Second feature icon'))
                    ->value($attributes['feature_2_icon'] ?? '')
            )
            ->add(
                'feature_2_title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Feature 2 Title'))
                    ->helperText(__('For Style 2 - Use line break for multi-line'))
                    ->placeholder('Fresh
Ambience')
            )
            ->add(
                'feature_2_description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Feature 2 Description'))
                    ->helperText(__('For Style 2'))
                    ->rows(2)
            )
            ->add(
                'booking_title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Booking Title'))
                    ->helperText(__('For Style 2 - Use line break for multi-line'))
                    ->placeholder('Booking Request :')
            )
            ->add(
                'booking_phone',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Booking Phone'))
                    ->helperText(__('For Style 2'))
                    ->placeholder('+80 (400) 123 4567')
            )
            ->add(
                'show_intro_video',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Show Intro Video Section'))
                    ->helperText(__('For Style 2 - Display video section after story'))
                    ->choices([
                        'yes' => __('Yes'),
                        'no' => __('No'),
                    ])
                    ->defaultValue('no')
            )
            ->add(
                'intro_video_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Intro Video URL'))
                    ->helperText(__('For Style 2 - YouTube or video URL'))
                    ->placeholder('https://www.youtube.com/watch?v=...')
            )
            ->add(
                'intro_background_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Intro Background Image'))
                    ->helperText(__('For Style 2 - Background for video section'))
                    ->value($attributes['intro_background_image'] ?? '')
            )
            ->add(
                'intro_animation_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Intro Animation Image'))
                    ->helperText(__('For Style 2 - Decorative animated image'))
                    ->value($attributes['intro_animation_image'] ?? '')
            );
    });

    Shortcode::register(
        'services-section',
        __('Services Section'),
        __('Display restaurant services with icons and descriptions'),
        function (ShortcodeCompiler $shortcode) {
            return Theme::partial('shortcodes.services-section.index', compact('shortcode'));
        }
    );

    Shortcode::setAdminConfig('services-section', function (array $attributes) {
        return ShortcodeForm::createFromArray($attributes)
            ->withLazyLoading()
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Perfect Spaces for Every Occasion')
                    ->helperText(__('Use <br> for line breaks'))
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('our services')
            )
            ->add(
                'service_1_icon',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Service 1 Icon'))
                    ->value($attributes['service_1_icon'] ?? '')
            )
            ->add(
                'service_1_title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Service 1 Title'))
                    ->helperText(__('Use line break for multi-line'))
                    ->placeholder("Party &\nCelebrations")
            )
            ->add(
                'service_1_description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Service 1 Description'))
                    ->rows(2)
            )
            ->add(
                'service_2_icon',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Service 2 Icon'))
                    ->value($attributes['service_2_icon'] ?? '')
            )
            ->add(
                'service_2_title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Service 2 Title'))
                    ->helperText(__('Use line break for multi-line'))
                    ->placeholder("Luxury\nFine Dining")
            )
            ->add(
                'service_2_description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Service 2 Description'))
                    ->rows(2)
            )
            ->add(
                'service_3_icon',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Service 3 Icon'))
                    ->value($attributes['service_3_icon'] ?? '')
            )
            ->add(
                'service_3_title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Service 3 Title'))
                    ->helperText(__('Use line break for multi-line'))
                    ->placeholder("Banquet\nHall")
            )
            ->add(
                'service_3_description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Service 3 Description'))
                    ->rows(2)
            )
            ->add(
                'service_4_icon',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Service 4 Icon'))
                    ->value($attributes['service_4_icon'] ?? '')
            )
            ->add(
                'service_4_title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Service 4 Title'))
                    ->helperText(__('Use line break for multi-line'))
                    ->placeholder("Outdoor\nCatering")
            )
            ->add(
                'service_4_description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Service 4 Description'))
                    ->rows(2)
            )
            ->add(
                'center_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Center Image'))
                    ->helperText(__('Central decorative image'))
                    ->value($attributes['center_image'] ?? '')
            );
    });

    Shortcode::register(
        'why-choose-us',
        __('Why Choose Us'),
        __('Display why choose us section with features and statistics'),
        function (ShortcodeCompiler $shortcode) {
            return Theme::partial('shortcodes.why-choose-us.index', compact('shortcode'));
        }
    );

    Shortcode::setAdminConfig('why-choose-us', function (array $attributes) {
        $form = ShortcodeForm::createFromArray($attributes)
            ->withLazyLoading()
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Why Dine With Us')
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('why choose us')
            );

        // Add feature blocks (4 features)
        for ($i = 1; $i <= 4; $i++) {
            $form = $form->add(
                "feature_title_{$i}",
                TextField::class,
                TextFieldOption::make()
                    ->label(__("Feature {$i} Title"))
                    ->placeholder(__('e.g., Skilled Chef'))
            )
            ->add(
                "feature_image_{$i}",
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__("Feature {$i} Image"))
            );
        }

        // Add statistics section
        $form = $form->add(
            'show_statistics',
            SelectField::class,
            SelectFieldOption::make()
                ->label(__('Show Statistics Section'))
                ->choices([
                    'yes' => __('Yes'),
                    'no' => __('No'),
                ])
                ->defaultValue('yes')
        );

        // Add statistic blocks (4 stats)
        for ($i = 1; $i <= 4; $i++) {
            $form = $form->add(
                "stat_number_{$i}",
                TextField::class,
                TextFieldOption::make()
                    ->label(__("Statistic {$i} Number"))
                    ->placeholder(__('e.g., 60'))
            )
            ->add(
                "stat_suffix_{$i}",
                TextField::class,
                TextFieldOption::make()
                    ->label(__("Statistic {$i} Suffix"))
                    ->placeholder(__('e.g., +'))
                    ->defaultValue('+')
            )
            ->add(
                "stat_title_{$i}",
                TextField::class,
                TextFieldOption::make()
                    ->label(__("Statistic {$i} Title"))
                    ->placeholder(__('e.g., monthly visitors'))
            )
            ->add(
                "stat_description_{$i}",
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__("Statistic {$i} Description"))
                    ->rows(2)
            );
        }

        return $form;
    });
});
