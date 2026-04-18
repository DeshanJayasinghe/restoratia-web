<!-- Banner Section -->
<section class="banner-section banner-standard-hero">
    {{-- Social Links --}}
    @include(Theme::getThemeNamespace('partials.shortcodes.hero-banner.partials.social-links'))

    {{-- Booking Call --}}
    @include(Theme::getThemeNamespace('partials.shortcodes.hero-banner.partials.booking-call'))

    <div class="banner-container">
        @if ($shortcode->slider_images)
            @php
                $sliderImages = explode(',', $shortcode->slider_images);
            @endphp
            <div class="banner-slider">
                <div class="swiper-wrapper">
                    @foreach ($sliderImages as $index => $image)
                        <!--Slide Item-->
                        <div class="swiper-slide slide-item">
                            <div
                                class="image-layer"
                                style="background-image: url({{ RvMedia::getImageUrl(trim($image)) }});"
                            ></div>
                            <div class="auto-container">
                                <div class="content-box">
                                    <div class="content">
                                        <div class="clearfix">
                                            <div class="inner">
                                                @if ($shortcode->{'subtitle_' . ($index + 1)})
                                                    <div class="subtitle">
                                                        <span>{{ $shortcode->{'subtitle_' . ($index + 1)} }}</span>
                                                    </div>
                                                @endif
                                                @if ($shortcode->{'title_' . ($index + 1)})
                                                    <h1>{{ $shortcode->{'title_' . ($index + 1)} }}</h1>
                                                @elseif($shortcode->title)
                                                    <h1>{{ $shortcode->title }}</h1>
                                                @endif
                                                @if ($shortcode->{'description_' . ($index + 1)})
                                                    @php
                                                        $slideDescription = $shortcode->{'description_' . ($index + 1)};
                                                        if (!empty($shortcode->highlight_text)) {
                                                            $slideDescription = str_replace($shortcode->highlight_text, '<span class="theme_color">' . $shortcode->highlight_text . '</span>', $slideDescription);
                                                        }
                                                    @endphp
                                                    <div class="text">{!! BaseHelper::clean($slideDescription) !!}</div>
                                                @elseif($shortcode->description)
                                                    @php
                                                        $slideDescription = $shortcode->description;
                                                        if (!empty($shortcode->highlight_text)) {
                                                            $slideDescription = str_replace($shortcode->highlight_text, '<span class="theme_color">' . $shortcode->highlight_text . '</span>', $slideDescription);
                                                        }
                                                    @endphp
                                                    <div class="text">{!! BaseHelper::clean($slideDescription) !!}</div>
                                                @endif
                                                <div
                                                    class="links-box wow fadeInUp"
                                                    data-wow-delay="0ms"
                                                    data-wow-duration="1500ms"
                                                >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-button-prev"><span class="fal fa-angle-left"></span></div>
                <div class="swiper-button-next"><span class="fal fa-angle-right"></span></div>
            </div>
        @endif
    </div>

    @if ($shortcode->book_table_url)
        <a
            href="{{ $shortcode->book_table_url }}"
            class="explore-menu-btn"
        >
            <span class="icon">
                <img
                    src="{{ Theme::asset()->url('images/resource/menu-badge-arrow.png') }}"
                    alt="{{ __('Book a Table') }}"
                    title="{{ __('Book a Table') }}"
                >
            </span>
        </a>
    @endif

    <!-- Curve at bottom -->
    <!-- Default (desktop) curve -->
    <svg
        class="bottom-curve curve-desktop"
        viewBox="0 0 1440 65"
        xmlns="http://www.w3.org/2000/svg"
        preserveAspectRatio="none"
    >
        <path
            fill="var(--color-two)"
            d="M0,65 C360,0 1080,0 1440,65 L1440,65 L0,65 Z"
        />
    </svg>

    <!-- Less curved version for tablets/mobile -->
    <svg
        class="bottom-curve curve-mobile"
        viewBox="0 0 1440 65"
        xmlns="http://www.w3.org/2000/svg"
        preserveAspectRatio="none"
    >
        <path
            fill="var(--color-two)"
            d="M0,65 C480,20 960,20 1440,65 L1440,65 L0,65 Z"
        />
    </svg>
</section>
<!--End Banner Section -->
