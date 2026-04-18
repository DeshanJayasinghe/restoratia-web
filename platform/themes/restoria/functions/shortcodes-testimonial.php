<?php

use Botble\Base\Forms\FieldOptions\MediaImageFieldOption;
use Botble\Base\Forms\FieldOptions\NumberFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\FieldOptions\UiSelectorFieldOption;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\NumberField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\Fields\UiSelectorField;
use Botble\Shortcode\Compilers\Shortcode as ShortcodeCompiler;
use Botble\Shortcode\Facades\Shortcode;
use Botble\Testimonial\Models\Testimonial;
use Botble\Theme\Facades\Theme;
use Theme\Restoria\Forms\ShortcodeForm;

app()->booted(function (): void {
    if (! is_plugin_active('testimonial')) {
        return;
    }

    Shortcode::register(
        'testimonials-section',
        __('Testimonials Section'),
        __('Display customer testimonials with ratings'),
        function (ShortcodeCompiler $shortcode) {
            $testimonials = Testimonial::query()
                ->wherePublished()
                ->limit($shortcode->limit ?: 6)
                ->get();

            return Theme::partial('shortcodes.testimonials-section.index', compact('shortcode', 'testimonials'));
        }
    );

    Shortcode::setAdminConfig('testimonials-section', function (array $attributes) {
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
                            'label' => __('Style 1 - With Stats and Thumbnails'),
                            'image' => Theme::asset()->url('images/shortcodes/testimonials/style-1.png'),
                        ],
                        'style-2' => [
                            'label' => __('Style 2 - Simple Cards with Rating'),
                            'image' => Theme::asset()->url('images/shortcodes/testimonials/style-2.png'),
                        ],
                        'style-3' => [
                            'label' => __('Style 3 - Two Column with Background'),
                            'image' => Theme::asset()->url('images/shortcodes/testimonials/style-3.png'),
                        ],
                    ])
            )
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Happy Testimonials')
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('Reviews')
            )
            ->add(
                'background_image',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Background Image'))
                    ->helperText(__('Used in Style 1 and Style 3'))
            )
            ->add(
                'happy_customers',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Happy Customers Count'))
                    ->defaultValue('25k+')
                    ->helperText(__('Used in Style 1'))
            )
            ->add(
                'happy_customers_label',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Happy Customers Label'))
                    ->defaultValue('happy customers')
                    ->helperText(__('Used in Style 1'))
            )
            ->add(
                'rating',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Rating'))
                    ->defaultValue('4.9/5')
                    ->helperText(__('Used in Style 1'))
            )
            ->add(
                'rating_label',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Rating Label'))
                    ->defaultValue('rated on google')
                    ->helperText(__('Used in Style 1'))
            )
            ->add(
                'limit',
                NumberField::class,
                NumberFieldOption::make()
                    ->label(__('Limit'))
                    ->defaultValue(6)
                    ->min(1)
                    ->max(20)
                    ->helperText(__('Number of testimonials to display'))
            );
    });
});
