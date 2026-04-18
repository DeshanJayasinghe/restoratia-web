<?php

use Botble\Base\Facades\BaseHelper;
use Botble\Shortcode\View\View;
use Botble\Theme\Theme;

return [
    'inherit' => null,

    'events' => [
        'beforeRenderTheme' => function (Theme $theme): void {
            $version = get_cms_version();

            if (BaseHelper::isRtlEnabled()) {
                $theme->asset()->usePath()->add('bootstrap', 'css/bootstrap.rtl.min.css');
            } else {
                $theme->asset()->usePath()->add('bootstrap', 'css/bootstrap.min.css');
            }

            $theme->asset()->usePath()->add('font-awesome', 'css/font-awesome.css');
            $theme->asset()->usePath()->add('simple-line-icons', 'css/simple-line-icons.css');
            $theme->asset()->usePath()->add('jquery-ui', 'css/jquery-ui.css');
            $theme->asset()->usePath()->add('jquery-fancybox', 'css/jquery.fancybox.min.css');
            $theme->asset()->usePath()->add('owl-css', 'css/owl.css');
            $theme->asset()->usePath()->add('swiper-css', 'css/swiper.css');
            $theme->asset()->usePath()->add('animate', 'css/animate.css');
            $theme->asset()->usePath()->add('style', 'css/style.css', version: $version);
            $theme->asset()->usePath()->add('main', 'css/main.css', version: $version);
            $theme->asset()->usePath()->add('responsive', 'css/responsive.css', version: $version);

            if (BaseHelper::isRtlEnabled()) {
                $theme->asset()->usePath()->add('main-rtl', 'css/rtl.css', version: $version);
            }

            $theme->asset()->container('footer')->usePath()->add('jquery', 'js/jquery.js');
            $theme->asset()->container('footer')->usePath()->add('bootstrap-js', 'js/bootstrap.bundle.min.js');
            $theme->asset()->container('footer')->usePath()->add('jquery-ui-js', 'js/jquery-ui.js');
            $theme->asset()->container('footer')->usePath()->add('jquery-fancybox-js', 'js/jquery.fancybox.js');
            $theme->asset()->container('footer')->usePath()->add('swiper-js', 'js/swiper.js');
            $theme->asset()->container('footer')->usePath()->add('owl-js', 'js/owl.js');
            $theme->asset()->container('footer')->usePath()->add('appear-js', 'js/appear.js');
            $theme->asset()->container('footer')->usePath()->add('wow-js', 'js/wow.js');
            $theme->asset()->container('footer')->usePath()->add('parallax-js', 'js/parallax.min.js');
            $theme->asset()->container('footer')->usePath()->add('custom-script', 'js/custom-script.js', version: $version);
            $theme->asset()->container('footer')->add('jquery-ui-i18n', 'https://ajax.googleapis.com/ajax/libs/jqueryui/1/i18n/jquery-ui-i18n.min.js', version: $version);
            $theme->asset()->container('footer')->usePath()->add('theme', 'js/theme.js', version: $version);
            $theme->asset()->container('footer')->usePath()->add('main', 'js/main.js', version: $version);

            if (function_exists('shortcode')) {
                $theme->composer(
                    [
                        'page',
                        'post',
                        'gallery',
                        'restaurant.menu-category',
                        'restaurant.menu-item',
                    ],
                    function (View $view): void {
                        $view->withShortcodes();
                    }
                );
            }
        },
    ],
];
