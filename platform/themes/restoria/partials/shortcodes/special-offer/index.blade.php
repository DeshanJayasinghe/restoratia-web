@php
    $style = $shortcode->style ?: 'style-1';
    $stylePath = Theme::getThemeNamespace('partials.shortcodes.special-offer.styles.' . $style);
@endphp

@includeIf($stylePath, [
    'shortcode' => $shortcode,
    'dishes' => $dishes ?? collect(),
])
