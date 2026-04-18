<section class="scrolling-banner-section">
    <div class="auto-container">
        <div class="content">
            @if ($shortcode->title)
                <h1>{!! BaseHelper::clean($shortcode->title) !!}</h1>
            @endif

            @if ($shortcode->description)
                @php
                    $description = $shortcode->description;
                    if (!empty($shortcode->highlight_text)) {
                        $description = str_replace($shortcode->highlight_text, '<span class="theme_color">' . $shortcode->highlight_text . '</span>', $description);
                    }
                @endphp
                <div class="text">{!! BaseHelper::clean($description) !!}</div>
            @endif

            @if ($shortcode->button_label && $shortcode->button_url)
                <div class="button-box">
                    <a
                        href="{{ $shortcode->button_url }}"
                        class="theme-btn btn-style-two clearfix"
                    >
                        <span class="btn-wrap">
                            <span class="text-one">{{ $shortcode->button_label }}</span>
                            <span class="text-two">{{ $shortcode->button_label }}</span>
                        </span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="rolling-gallery-container">
        <div class="rolling-gallery-outer">
            @php
                $images = [];
                // Collect all rolling images
                for ($i = 1; $i <= 6; $i++) {
                    if ($shortcode->{"rolling_image_{$i}"}) {
                        $images[] = $shortcode->{"rolling_image_{$i}"};
                    }
                }
            @endphp

            <!-- First set of images -->
            @foreach ($images as $image)
                <div class="rolling-image">
                    @if (filter_var($image, FILTER_VALIDATE_URL))
                        <img
                            src="{{ $image }}"
                            alt="{{ __('Rolling Image') }}"
                        />
                    @else
                        {!! RvMedia::image($image, __('Rolling Image')) !!}
                    @endif
                </div>
            @endforeach

            <!-- Duplicate set for seamless looping -->
            @foreach ($images as $image)
                <div class="rolling-image">
                    @if (filter_var($image, FILTER_VALIDATE_URL))
                        <img
                            src="{{ $image }}"
                            alt="{{ __('Rolling Image') }}"
                        />
                    @else
                        {!! RvMedia::image($image, __('Rolling Image')) !!}
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
