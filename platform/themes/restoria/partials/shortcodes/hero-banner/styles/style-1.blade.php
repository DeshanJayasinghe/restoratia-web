<section class="banner-section">
    @include(Theme::getThemeNamespace('partials.shortcodes.hero-banner.partials.social-links'))

    @include(Theme::getThemeNamespace('partials.shortcodes.hero-banner.partials.booking-call'))

    <!-- Banner Inner Container -->
    <div class="banner-container">
        <div class="auto-container">

            <!-- Text content moved above Swiper -->
            <div class="content-box banner-text-top">
                <div class="content">
                    <div class="clearfix">
                        <div class="inner">
                            @if ($shortcode->title)
                                <h1>{{ $shortcode->title }}</h1>
                            @endif
                            @if ($shortcode->description)
                                @php
                                    $description = $shortcode->description;

                                    if ($highlightText = $shortcode->highlight_text) {
                                        $description = str_replace($highlightText, '<span class="theme_color">' . $highlightText . '</span>', $description);
                                    }
                                @endphp
                                <div class="text">{!! BaseHelper::clean($description) !!}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if ($shortcode->slider_images)
                @php
                    $sliderImages = explode(',', $shortcode->slider_images);
                @endphp
                <div class="banner-slider slider-contained">
                    <div class="swiper-wrapper">
                        @foreach ($sliderImages as $image)
                            <!--Slide Item-->
                            <div class="swiper-slide slide-item">
                                <div
                                    class="image-layer"
                                    style="background-image: url({{ RvMedia::getImageUrl(trim($image)) }});"
                                ></div>
                            </div>
                        @endforeach
                    </div>

                    <div class="swiper-button-prev"><span class="fal fa-angle-left"></span></div>
                    <div class="swiper-button-next"><span class="fal fa-angle-right"></span></div>
                </div>
            @endif

            <!-- location and time info -->
            <div class="hero-info">
                <div class="top-bar-content">
                    @if ($shortcode->restaurant_address)
                        <div class="info-item">
                            <span class="label">{{ __('VISIT US') }} :</span> {{ $shortcode->restaurant_address }}
                        </div>
                    @endif

                    <div class="separator">
                        <img
                            src="{{ Theme::asset()->url('images/icons/star-element.svg') }}"
                            alt="{{ __('separator') }}"
                        >
                    </div>

                    @if ($shortcode->opening_hours)
                        <div class="info-item">
                            <span class="label">{{ __('WE ARE OPEN') }} :</span> {{ $shortcode->opening_hours }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    @if (theme_option('show_book_table_button', 'yes') == 'yes')
        <a
            href="{{ theme_option('book_table_url', '#') }}"
            class="book-btn"
        >
            <span class="icon">
                <img
                    src="{{ Theme::asset()->url('images/resource/book-icon-1.png') }}"
                    alt="{{ __('Book a Table') }}"
                    title="{{ __('Book a Table') }}"
                >
            </span>
        </a>
    @endif
</section>
