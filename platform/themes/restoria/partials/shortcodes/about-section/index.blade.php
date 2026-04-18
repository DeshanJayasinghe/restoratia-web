@php
    $style = $shortcode->style ?: 'style-1';
    $stylePath = Theme::getThemeNamespace('partials.shortcodes.about-section.styles.' . $style);
@endphp

@includeIf($stylePath, [
    'shortcode' => $shortcode,
])
