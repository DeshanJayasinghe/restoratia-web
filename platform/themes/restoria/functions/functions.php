<?php

use Botble\Base\Forms\FieldOptions\MediaImageFieldOption;
use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Media\Facades\RvMedia;
use Botble\Menu\Facades\Menu;
use Botble\Newsletter\Facades\Newsletter;
use Botble\Newsletter\Forms\Fronts\NewsletterForm;
use Botble\Page\Forms\PageForm;
use Botble\Theme\Facades\Theme;
use Botble\Theme\Supports\ThemeSupport;
use Botble\Theme\Typography\TypographyItem;

register_page_template([
    'default' => __('Default'),
    'single-content' => __('Single Content'),
    'full-width' => __('Full width'),
]);

app()->booted(function (): void {
    ThemeSupport::registerSiteCopyright();
    ThemeSupport::registerSocialLinks();
    ThemeSupport::registerSocialSharing();
    ThemeSupport::registerPreloader();
    ThemeSupport::registerToastNotification();
    ThemeSupport::registerLazyLoadImages();
    ThemeSupport::registerDateFormatOption();
    ThemeSupport::registerSiteLogoHeight(46);

    Theme::typography()
        ->registerFontFamilies([
            new TypographyItem('primary', __('Primary'), 'Urbanist'),
            new TypographyItem('heading', __('Heading'), 'Fraunces'),
        ])
        ->registerFontSizes([
            new TypographyItem('h1', __('Heading 1'), 80),
            new TypographyItem('h2', __('Heading 2'), 60),
            new TypographyItem('h3', __('Heading 3'), 40),
            new TypographyItem('h4', __('Heading 4'), 30),
            new TypographyItem('h5', __('Heading 5'), 20),
            new TypographyItem('h6', __('Heading 6'), 16),
            new TypographyItem('body', __('Body'), 16),
        ]);

    if (is_plugin_active('newsletter')) {
        Newsletter::registerNewsletterPopup();

        NewsletterForm::extend(function (NewsletterForm $form) {
            return $form->formClass('newsletter-form-footer');
        });
    }

    add_filter('cms_custom_fonts', function (array $customFonts) {
        $customFonts[] = 'Urbanist';
        $customFonts[] = 'Fraunces';

        return $customFonts;
    }, 120);

    add_filter('theme_preloader_versions', function (): array {
        return [
            'v1' => __('Default'),
            'v2' => __('Restaurant Style'),
        ];
    }, 128);

    add_filter('theme_preloader', function (string $preloader): string {
        if (theme_option('preloader_version', 'v1') === 'v2') {
            return Theme::partial('preloader');
        }

        return $preloader;
    }, 128);

    remove_sidebar('primary_sidebar');

    register_sidebar([
        'id' => 'footer_sidebar',
        'name' => __('Footer Sidebar'),
        'description' => __('Add widgets to display site information, contact details, and newsletter in the footer.'),
    ]);

    register_sidebar([
        'id' => 'footer_bottom_sidebar',
        'name' => __('Footer Bottom Sidebar'),
        'description' => __('Add widgets to display copyright, social links, and developer text in the bottom footer.'),
    ]);

    register_sidebar([
        'id' => 'info_bar_sidebar',
        'name' => __('Info Bar Sidebar'),
        'description' => __('Add widgets to display logo, about, contact info and social links in the info bar.'),
    ]);

    register_sidebar([
        'id' => 'blog_sidebar',
        'name' => __('Blog Sidebar'),
        'description' => __('Add widgets to display blog-related content like recent posts, categories, and tags.'),
    ]);

    RvMedia::addSize('medium', 1024, 1024)
        ->addSize('rectangle', 1024, 512);

    Menu::useMenuItemIconImage();

    PageForm::extend(function (PageForm $form): void {
        if (! Theme::breadcrumb()->enabled()) {
            return;
        }

        $form
            ->add(
                'breadcrumb_enabled',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Breadcrumb enabled'))
                    ->choices([
                        true => __('Yes'),
                        false => __('No'),
                    ])
                    ->metadata()
            )
            ->add(
                'breadcrumb_background',
                MediaImageField::class,
                MediaImageFieldOption::make()
                    ->label(__('Breadcrumb background'))
                    ->metadata()
            );
    });

    add_filter('ads_locations', function (array $locations) {
        return [
            ...$locations,
            'main_content_before' => __('Main Content (before)'),
            'main_content_after' => __('Main Content (after)'),
            'footer_before' => __('Footer (before)'),
            'footer_after' => __('Footer (after)'),
            'hero_section' => __('Hero Section'),
            'menu_section' => __('Menu Section'),
        ];
    }, 128);

    if (is_plugin_active('blog')) {
        add_action('rendering_single__category', function ($screen, $category, $data): void {
            if (isset($data['posts'])) {
                $data['posts']->loadMissing('categories');
            }
        }, 120, 3);

        add_action('rendering_single__tag', function ($screen, $tag, $data): void {
            if (isset($data['posts'])) {
                $data['posts']->loadMissing('categories');
            }
        }, 120, 3);
    }
});
