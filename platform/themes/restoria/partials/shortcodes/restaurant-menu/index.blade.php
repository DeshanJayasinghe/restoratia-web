@php
    $style = $shortcode->style ?: 'style-1';
    $stylePath = Theme::getThemeNamespace('partials.shortcodes.restaurant-menu.styles.' . $style);
@endphp

@includeIf($stylePath, [
    'shortcode' => $shortcode,
    'featuredCategories' => $featuredCategories ?? collect(),
])
