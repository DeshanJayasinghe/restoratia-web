@php
    $style = $shortcode->style ?: 'style-1';
    $stylePath = Theme::getThemeNamespace('partials.shortcodes.hero-banner.styles.' . $style);
@endphp

@includeIf($stylePath, [
    'shortcode' => $shortcode,
])
