<!DOCTYPE html>
<html {!! Theme::htmlAttributes() !!}>
    <head>
        <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=5, user-scalable=1" name="viewport"/>

        <style>
            :root {
                --primary-color: {{ $primaryColor = theme_option('primary_color', '#c19d56') }};
                --secondary-color: {{ $secondaryColor = theme_option('secondary_color', '#1e1e1e') }};
                --accent-color: {{ theme_option('accent_color', '#c8a565') }};
                --heading-color: {{ theme_option('heading_color', '#222222') }};
                --text-color: {{ theme_option('text_color', '#666666') }};
                --link-color: {{ theme_option('link_color', '#c19d56') }};
                --link-hover-color: {{ theme_option('link_hover_color', '#a88548') }};
                --header-background-color: {{ theme_option('header_background_color', 'transparent') }};
                --header-text-color: {{ theme_option('header_text_color', '#ffffff') }};
                --footer-background-color: {{ theme_option('footer_background_color', '#1e1e1e') }};
                --footer-text-color: {{ theme_option('footer_text_color', '#999999') }};
                --footer-link-color: {{ theme_option('footer_link_color', '#cccccc') }};
                --footer-link-hover-color: {{ theme_option('footer_link_hover_color', '#c19d56') }};
                --footer-text-muted-color: {{ theme_option('footer_text_muted_color', '#c7c7c7') }};
                --button-background-color: {{ theme_option('button_background_color', '#c19d56') }};
                --button-text-color: {{ theme_option('button_text_color', '#ffffff') }};
                --button-hover-background-color: {{ theme_option('button_hover_background_color', '#222222') }};
                --button-hover-text-color: {{ theme_option('button_hover_text_color', '#ffffff') }};
                --menu-background-color: {{ theme_option('menu_background_color', '#ffffff') }};
                --menu-text-color: {{ theme_option('menu_text_color', '#ffffff') }};
                --menu-hover-color: {{ theme_option('menu_hover_color', '#c19d56') }};
                --border-color: {{ theme_option('border_color', '#e8e8e8') }};
                --primary-color-rgb: {{ implode(',', BaseHelper::hexToRgb($primaryColor)) }};
                --secondary-color-rgb: {{ implode(',', BaseHelper::hexToRgb($secondaryColor)) }};
                --main-color: var(--primary-color) !important;
                --color-one: #ffffff;
                --color-two: var(--secondary-color);
                --color-three: var(--accent-color);
                --color-four: var(--border-color);
                --color-five: #ffffff;
                --black-color: var(--secondary-color);
                --white-color: #ffffff;
                --black-color-opacity: rgba(30, 30, 30, 0.5);
                --white-color-opacity-three: rgba(255, 255, 255, 0.3);
                --primary-font: {{ theme_option('tp_primary_font', 'Urbanist') }};
                --heading-font: {{ theme_option('tp_heading_font', 'Fraunces') }};
                --tc-body-font-family: var(--primary-font);
                --tc-heading-font-family: var(--heading-font);
                --tc-display-font-family: var(--heading-font);
                --tc-body-font-size: {{ theme_option('tp_body_font_size', '16') }}px;
                --tc-h1-font-size: {{ theme_option('tp_h1_font_size', '60') }}px;
                --tc-h2-font-size: {{ theme_option('tp_h2_font_size', '48') }}px;
                --tc-h3-font-size: {{ theme_option('tp_h3_font_size', '38') }}px;
                --tc-h4-font-size: {{ theme_option('tp_h4_font_size', '31') }}px;
                --tc-h5-font-size: {{ theme_option('tp_h5_font_size', '25') }}px;
                --tc-h6-font-size: {{ theme_option('tp_h6_font_size', '20') }}px;
                --body-bg-color: var(--color-one);
            }
        </style>

        {!! Theme::header() !!}
    </head>

    <body {!! Theme::bodyAttributes() !!}>
        {!! apply_filters(THEME_FRONT_BODY, null) !!}

        <div class="page-wrapper">
            {!! Theme::breadcrumb()->render(Theme::getThemeNamespace('partials.breadcrumb')) !!}

            @yield('content')
        </div>

        {!! Theme::footer() !!}
    </body>

</html>
