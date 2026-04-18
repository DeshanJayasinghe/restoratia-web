<?php

use Botble\Base\Forms\FieldOptions\NumberFieldOption;
use Botble\Base\Forms\FieldOptions\TextFieldOption;
use Botble\Base\Forms\Fields\NumberField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Blog\Models\Post;
use Botble\Shortcode\Compilers\Shortcode as ShortcodeCompiler;
use Botble\Shortcode\Facades\Shortcode;
use Botble\Theme\Facades\Theme;
use Theme\Restoria\Forms\ShortcodeForm;

app()->booted(function (): void {
    if (! is_plugin_active('blog')) {
        return;
    }

    Shortcode::register(
        'news-section',
        __('News Section'),
        __('Display latest blog posts'),
        function (ShortcodeCompiler $shortcode) {
            $posts = Post::query()
                ->wherePublished()
                ->with('slugable')
                ->latest()
                ->limit($shortcode->limit ?: 3)
                ->get();

            $posts->loadMissing('categories');

            return Theme::partial('shortcodes.news-section.index', compact('shortcode', 'posts'));
        }
    );

    Shortcode::setAdminConfig('news-section', function (array $attributes) {
        return ShortcodeForm::createFromArray($attributes)
            ->withLazyLoading()
            ->add(
                'title',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Title'))
                    ->defaultValue('Latest Blog Post')
            )
            ->add(
                'subtitle',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Subtitle'))
                    ->defaultValue('recent updates')
            )
            ->add(
                'limit',
                NumberField::class,
                NumberFieldOption::make()
                    ->label(__('Number of Posts'))
                    ->defaultValue(3)
                    ->min(1)
                    ->max(12)
            )
            ->add(
                'view_more_text',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Blog Button Text'))
                    ->defaultValue('Read more blog')
            )
            ->add(
                'view_more_url',
                TextField::class,
                TextFieldOption::make()
                    ->label(__('Blog Button URL'))
                    ->placeholder('/blog')
            );
    });
});
