<?php

use Botble\Base\Forms\FieldOptions\NumberFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\FieldOptions\UiSelectorFieldOption;
use Botble\Base\Forms\Fields\NumberField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\Fields\UiSelectorField;
use Botble\Gallery\Models\Gallery;
use Botble\Shortcode\Compilers\Shortcode as ShortcodeCompiler;
use Botble\Shortcode\Facades\Shortcode;
use Botble\Theme\Facades\Theme;
use Theme\Restoria\Forms\ShortcodeForm;

app()->booted(callback: function (): void {
    if (! is_plugin_active('gallery')) {
        return;
    }

    Shortcode::register(
        'gallery-section',
        __('Gallery Section'),
        __('Display gallery images'),
        function (ShortcodeCompiler $shortcode) {
            $galleryIds = Shortcode::fields()->getIds('gallery_ids', $shortcode);

            if ($galleryIds) {
                $galleries = Gallery::query()
                    ->with('slugable')
                    ->whereIn('id', $galleryIds)
                    ->wherePublished()
                    ->orderBy('order')
                    ->limit($shortcode->limit ?: 4)
                    ->get();
            } else {
                $galleries = Gallery::query()
                    ->with('slugable')
                    ->wherePublished()
                    ->where('is_featured', true)
                    ->oldest('order')
                    ->limit($shortcode->limit ?: 4)
                    ->get();
            }

            return Theme::partial('shortcodes.gallery-section.index', compact('shortcode', 'galleries'));
        }
    );

    Shortcode::setAdminConfig('gallery-section', function (array $attributes) {
        $galleries = Gallery::query()
            ->wherePublished()
            ->pluck('name', 'id')
            ->all();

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
                            'label' => __('Style 1 - Grid Layout'),
                            'image' => Theme::asset()->url('images/shortcodes/gallery-section/style-1.png'),
                        ],
                        'style-2' => [
                            'label' => __('Style 2 - Carousel Slider'),
                            'image' => Theme::asset()->url('images/shortcodes/gallery-section/style-2.png'),
                        ],
                    ])
            )
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Gallery')
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('Our Work')
            )
            ->add(
                'gallery_ids',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Galleries'))
                    ->choices($galleries)
                    ->multiple()
                    ->searchable()
                    ->helperText(__('Select galleries to display. Leave empty to show featured galleries.'))
                    ->selected(Shortcode::fields()->parseIds($attributes['gallery_ids'] ?? ''))
            )
            ->add(
                'limit',
                NumberField::class,
                NumberFieldOption::make()
                    ->label(__('Number of Galleries'))
                    ->defaultValue(4)
                    ->min(1)
                    ->max(12)
                    ->helperText(__('Number of galleries to display'))
            )
            ->add(
                'show_view_more_button',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Show View More Button'))
                    ->choices([
                        'yes' => __('Yes'),
                        'no' => __('No'),
                    ])
                    ->defaultValue('yes')
            )
            ->add(
                'view_more_text',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('View More Button Text'))
                    ->defaultValue('View All Galleries')
            )
            ->add(
                'view_more_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('View More Button URL'))
                    ->placeholder('/galleries')
            )
            ->add(
                'instagram_handle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Instagram Handle'))
                    ->placeholder('restoria_restaurant')
                    ->helperText(__('Instagram username (without @) - used in Style 4'))
            );
    });
});
