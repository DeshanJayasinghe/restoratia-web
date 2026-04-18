@php
    $style = $shortcode->style ?? 'style-1';
    $stylePath = Theme::getThemeNamespace('partials.shortcodes.gallery-section.styles.' . $style);
@endphp

@if (view()->exists($stylePath))
    @include($stylePath)
@else
    @include(Theme::getThemeNamespace('partials.shortcodes.gallery-section.styles.style-1'))
@endif
