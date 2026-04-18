<?php

use Botble\Base\Forms\FieldOptions\MediaImageFieldOption;
use Botble\Base\Forms\FieldOptions\NumberFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\FieldOptions\TextareaFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\FieldOptions\UiSelectorFieldOption;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\NumberField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\Fields\UiSelectorField;
use Botble\Restaurant\Forms\Fronts\ReservationForm;
use Botble\Restaurant\Models\Chef;
use Botble\Restaurant\Models\MenuCategory;
use Botble\Restaurant\Models\MenuItem;
use Botble\Shortcode\Compilers\Shortcode as ShortcodeCompiler;
use Botble\Shortcode\Facades\Shortcode;
use Botble\Theme\Facades\Theme;
use Theme\Restoria\Forms\ShortcodeForm;

app()->booted(function (): void {
    if (! is_plugin_active('restaurant')) {
        return;
    }

    Shortcode::register(
        'restaurant-menu',
        __('Restaurant Menu'),
        __('Display restaurant menu categories'),
        function (ShortcodeCompiler $shortcode) {
            $categoryIds = Shortcode::fields()->getIds('featured_categories', $shortcode);

            if ($categoryIds) {
                $featuredCategories = MenuCategory::query()
                    ->whereIn('id', $categoryIds)
                    ->wherePublished()
                    ->with([
                        'items' => function ($query): void {
                            $query->wherePublished()->with('slugable');
                        },
                    ])
                    ->get();
            } else {
                $featuredCategories = MenuCategory::query()
                    ->wherePublished()
                    ->where('is_featured', true)
                    ->with([
                        'items' => function ($query): void {
                            $query->wherePublished()->with('slugable');
                        },
                    ])
                    ->get();
            }

            foreach ($featuredCategories as $category) {
                $category->items->loadMissing('category');
            }

            return Theme::partial('shortcodes.restaurant-menu.index', compact('shortcode', 'featuredCategories'));
        }
    );

    Shortcode::setAdminConfig('restaurant-menu', function (array $attributes) {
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
                            'label' => __('Style 1 - Card Style with Corners'),
                            'image' => Theme::asset()->url('images/shortcodes/restaurant-menu/style-1.png'),
                        ],
                        'style-2' => [
                            'label' => __('Style 2 - Grid with Images'),
                            'image' => Theme::asset()->url('images/shortcodes/restaurant-menu/style-2.png'),
                        ],
                        'style-3' => [
                            'label' => __('Style 3 - Side by Side'),
                            'image' => Theme::asset()->url('images/shortcodes/restaurant-menu/style-3.png'),
                        ],
                        'style-4' => [
                            'label' => __('Style 4 - Tabbed Menu'),
                            'image' => Theme::asset()->url('images/shortcodes/restaurant-menu/style-4.png'),
                        ],
                        'style-5' => [
                            'label' => __('Style 5 - Two Columns'),
                            'image' => Theme::asset()->url('images/shortcodes/restaurant-menu/style-5.png'),
                        ],
                        'style-6' => [
                            'label' => __('Style 6 - Menu Categories with Icons'),
                            'image' => Theme::asset()->url('images/shortcodes/restaurant-menu/style-6.png'),
                        ],
                    ])
            )
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Our Menu')
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('Culinary Excellence')
            )
            ->add(
                'description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Description'))
                    ->rows(3)
            );

        $categories = MenuCategory::query()
            ->wherePublished()
            ->pluck('name', 'id')
            ->all();

        $form->add(
            'featured_categories',
            SelectField::class,
            SelectFieldOption::make()
                ->label(__('Categories'))
                ->choices($categories)
                ->multiple()
                ->searchable()
                ->helperText(__('Select categories to display. Leave empty to show featured categories.'))
                ->selected(Shortcode::fields()->parseIds($attributes['featured_categories'] ?? ''))
        );

        return $form
            ->add(
                'opening_hours',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Opening Hours'))
                    ->placeholder('During winter daily from 7:00 pm to 9:00 pm')
                    ->helperText(__('Used in Style 4'))
            )
            ->add(
                'button_label',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Button Label'))
                    ->defaultValue('View All Menu')
            )
            ->add(
                'menu_page_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Menu Page URL'))
                    ->placeholder('/menu')
            );
    });

    Shortcode::register(
        'special-offer',
        __('Special Offer'),
        __('Display special dishes with carousel'),
        function (ShortcodeCompiler $shortcode) {
            $dishes = MenuItem::query()
                ->wherePublished()
                ->when(
                    $categoryIds = Shortcode::fields()->getIds('dish_category_ids', $shortcode),
                    function ($query) use ($categoryIds): void {
                        $query->whereIn('category_id', $categoryIds);
                    }
                )
                ->with('slugable')
                ->limit($shortcode->limit ?: 8)
                ->get();

            $dishes->loadMissing('category');

            return Theme::partial('shortcodes.special-offer.index', compact('shortcode', 'dishes'));
        }
    );

    Shortcode::setAdminConfig('special-offer', function (array $attributes) {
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
                            'label' => __('Style 1 - Carousel Section'),
                            'image' => Theme::asset()->url('images/shortcodes/special-offer/style-1.png'),
                        ],
                        'style-2' => [
                            'label' => __('Style 2 - Split Layout with Side Image'),
                            'image' => Theme::asset()->url('images/shortcodes/special-offer/style-2.png'),
                        ],
                        'style-3' => [
                            'label' => __('Style 3 - Grid Layout (We Offer Style)'),
                            'image' => Theme::asset()->url('images/shortcodes/special-offer/style-3.png'),
                        ],
                    ])
            )
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Special Dishes')
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('Popular')
            )
            ->add(
                'background_text',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Background Text'))
                    ->placeholder(__('e.g., OFFERS'))
                    ->helperText(__('Large background text for Style 3'))
            )
            ->add(
                'badge_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Badge Image'))
                    ->helperText(__('Title badge image for Style 3'))
            )
            ->add(
                'display_mode',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Display Mode'))
                    ->choices([
                        'dishes' => __('Show Dishes'),
                        'categories' => __('Show Categories'),
                    ])
                    ->defaultValue('dishes')
                    ->helperText(__('For Style 3: Choose to display dishes or categories'))
            )
            ->add(
                'category_ids',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Category IDs'))
                    ->placeholder(__('e.g., 1,2,3'))
                    ->helperText(__('For Style 3 with category mode: Comma-separated category IDs'))
            )
            ->add(
                'show_dishes',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Show Dishes'))
                    ->choices([
                        'yes' => __('Yes'),
                        'no' => __('No'),
                    ])
                    ->defaultValue('yes')
            );

        $categories = MenuCategory::query()
            ->wherePublished()
            ->pluck('name', 'id')
            ->all();

        $form->add(
            'dish_category_ids',
            SelectField::class,
            SelectFieldOption::make()
                ->label(__('Dish Categories'))
                ->choices($categories)
                ->multiple()
                ->searchable()
                ->helperText(__('Select categories to filter dishes'))
                ->selected(Shortcode::fields()->parseIds($attributes['dish_category_ids'] ?? ''))
        );

        return $form
            ->add(
                'limit',
                NumberField::class,
                NumberFieldOption::make()
                    ->label(__('Limit'))
                    ->defaultValue(8)
                    ->min(1)
                    ->max(20)
            )
            ->add(
                'show_menu_button',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Show Menu Button'))
                    ->choices([
                        'yes' => __('Yes'),
                        'no' => __('No'),
                    ])
                    ->defaultValue('yes')
            )
            ->add(
                'menu_button_text',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Menu Button Text'))
                    ->defaultValue('view menu')
            )
            ->add(
                'menu_button_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Menu Button URL'))
                    ->placeholder('/menu')
            )
            ->add(
                'background_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Background Image'))
                    ->helperText(__('Used in Style 2'))
            );
    });

    Shortcode::register(
        'reserve-section',
        __('Reserve Section'),
        __('Display reservation form with split layout'),
        function (ShortcodeCompiler $shortcode) {
            $form = ReservationForm::create();

            return Theme::partial('shortcodes.reserve-section.index', compact('shortcode', 'form'));
        }
    );

    Shortcode::setAdminConfig('reserve-section', function (array $attributes) {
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
                            'label' => __('Style 1 - Split Screen with Video'),
                            'image' => Theme::asset()->url('images/shortcodes/reserve-section/style-1.png'),
                        ],
                        'style-2' => [
                            'label' => __('Style 2 - Centered with Background'),
                            'image' => Theme::asset()->url('images/shortcodes/reserve-section/style-2.png'),
                        ],
                        'style-3' => [
                            'label' => __('Style 3 - Form with Side Images'),
                            'image' => Theme::asset()->url('images/shortcodes/reserve-section/style-3.png'),
                        ],
                    ])
            )
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Book A Table')
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('Online reservation')
            )
            ->add(
                'booking_text',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Booking Text'))
                    ->defaultValue('Booking request')
            )
            ->add(
                'background_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Background Image'))
            )
            ->add(
                'video_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Video Image'))
            )
            ->add(
                'video_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Video URL'))
                    ->placeholder('https://www.youtube.com/watch?v=...')
                    ->helperText(__('YouTube or video URL for lightbox popup'))
            )
            ->add(
                'visit_title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Visit Title'))
                    ->defaultValue('visit us')
            )
            ->add(
                'restaurant_address',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Restaurant Address'))
                    ->helperText(__('Leave empty to use theme option address'))
            )
            ->add(
                'lunch_time',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Lunch Time'))
                    ->placeholder('10.00 am – 3:30 pm')
            )
            ->add(
                'dinner_time',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Dinner Time'))
                    ->placeholder('08.00 pm – 10:30 pm')
            )
            ->add(
                'left_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Left Image'))
                    ->helperText(__('Used in Style 3'))
            )
            ->add(
                'right_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Right Image'))
                    ->helperText(__('Used in Style 3'))
            );
    });

    Shortcode::register(
        'chef-section',
        __('Chef Section'),
        __('Display chef information with images'),
        function (ShortcodeCompiler $shortcode) {
            $chefs = Chef::query()
                ->wherePublished()
                ->oldest('order')
                ->limit($shortcode->limit ?: 4)
                ->get();

            return Theme::partial('shortcodes.chef-section.index', compact('shortcode', 'chefs'));
        }
    );

    Shortcode::setAdminConfig('chef-section', function (array $attributes) {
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
                            'label' => __('Style 1 - Chef Images Grid'),
                            'image' => Theme::asset()->url('images/shortcodes/chef-section/style-1.png'),
                        ],
                        'style-2' => [
                            'label' => __('Style 2 - Chef Bio (Image Left, Content Right)'),
                            'image' => Theme::asset()->url('images/shortcodes/chef-section/style-2.png'),
                        ],
                        'style-3' => [
                            'label' => __('Style 3 - Chef Bio (Content Left, Image Right)'),
                            'image' => Theme::asset()->url('images/shortcodes/chef-section/style-3.png'),
                        ],
                    ])
            )
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Meet Our Chefs')
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('our talented team')
            )
            ->add(
                'description',
                TextareaField::class,
                TextareaFieldOption::make()
                    ->label(__('Description'))
                    ->placeholder(__('Brief description about the chef team'))
                    ->rows(3)
            )
            ->add(
                'chef_name',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Chef Name'))
                    ->defaultValue('Chef Lorenzo')
                    ->helperText(__('Used in Style 2 and 3'))
            )
            ->add(
                'chef_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Chef Thumb Image'))
                    ->helperText(__('Chef portrait for Style 2 and 3'))
            )
            ->add(
                'background_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Background Image'))
                    ->helperText(__('Large background image for Style 2 and 3'))
            )
            ->add(
                'chef_image_1',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Chef Image 1'))
                    ->helperText(__('Used in Style 1'))
            )
            ->add(
                'chef_image_2',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Chef Image 2'))
                    ->helperText(__('Used in Style 1'))
            )
            ->add(
                'chef_image_3',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Chef Image 3'))
                    ->helperText(__('Used in Style 1'))
            )
            ->add(
                'chef_badge',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Chef Badge/Stamp'))
                    ->helperText(__('Round badge or stamp image for Style 1'))
            )
            ->add(
                'button_label',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Button Label'))
                    ->defaultValue('meet our team')
                    ->helperText(__('For Style 2 and 3'))
            )
            ->add(
                'button_text',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Button Text'))
                    ->defaultValue('meet our team')
                    ->helperText(__('For Style 1'))
            )
            ->add(
                'button_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Button URL'))
                    ->placeholder('/chefs')
            )
            ->add(
                'show_button',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Show Button'))
                    ->choices([
                        'yes' => __('Yes'),
                        'no' => __('No'),
                    ])
                    ->defaultValue('yes')
                    ->helperText(__('For Style 1'))
            );
    });
});
