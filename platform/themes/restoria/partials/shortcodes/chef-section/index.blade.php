@php
    $style = $shortcode->style ?: 'style-1';
@endphp

@include(Theme::getThemeNamespace('partials.shortcodes.chef-section.styles.' . $style))