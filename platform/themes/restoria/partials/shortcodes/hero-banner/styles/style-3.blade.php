<!--Video Section -->
<div class="bg-video-wrap">
    {{-- Social Links --}}
    @include(Theme::getThemeNamespace('partials.shortcodes.hero-banner.partials.social-links'))

    {{-- Booking Call --}}
    @include(Theme::getThemeNamespace('partials.shortcodes.hero-banner.partials.booking-call'))

    @if ($shortcode->video_url)
        <video
            src="{{ RvMedia::getImageUrl($shortcode->video_url) }}"
            loop
            muted
            autoplay
        >
        </video>
    @endif

    <!-- overlay bg -->
    <div class="overlay">
    </div>

    <!-- content -->
    <div class="auto-container">
        <div class="content-box">
            <div class="content">
                <div class="inner">
                    @if ($shortcode->title)
                        @php
                            $title = $shortcode->title;
                            $title = str_replace(['\n', '\\n'], '<br>', $title);

                            if ($shortcode->highlight_text) {
                                $title = str_replace($shortcode->highlight_text, '<span>' . $shortcode->highlight_text . '</span>', $title);
                            }
                        @endphp
                        <h1>{!! BaseHelper::clean($title) !!}</h1>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- cta -->
    @if ($shortcode->book_table_url)
        <a
            href="{{ $shortcode->book_table_url }}"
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
</div>
