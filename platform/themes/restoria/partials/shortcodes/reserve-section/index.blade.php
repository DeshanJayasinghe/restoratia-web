@php
    $style = $shortcode->style ?: 'style-1';
    $stylePath = Theme::getThemeNamespace('partials.shortcodes.reserve-section.styles.' . $style);
@endphp

@includeIf($stylePath, [
    'shortcode' => $shortcode,
    'form' => $form ?? null,
])
