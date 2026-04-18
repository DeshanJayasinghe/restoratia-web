<!--Special Offer Section-->
<section class="special-offer section-kt">
    <div class="outer-container">
        <div class="auto-container">
            <div class="title-box centered">
                @if ($shortcode->subtitle)
                    <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                @endif
                @if ($shortcode->title)
                    <h2>{{ $shortcode->title }}</h2>
                @endif
            </div>

            @if (isset($dishes) && $dishes->isNotEmpty())
                <div class="dish-gallery-slider dish-gallery-slider-style-1 owl-theme owl-carousel">
                    @foreach ($dishes as $index => $dish)
                        <!--Slide Item-->
                        <div class="offer-block-two {{ $index % 2 == 1 ? 'rounded' : '' }}">
                            <div class="inner-box">
                                @if ($dish->category && $dish->category->name)
                                    <div class="cat-name">{{ $dish->category->name }}</div>
                                @endif
                                <div class="image">
                                    <a href="{{ $dish->url }}">
                                        @if ($dish->image)
                                            <img
                                                src="{{ RvMedia::getImageUrl($dish->image) }}"
                                                alt="{{ $dish->name }}"
                                            >
                                        @endif
                                    </a>
                                </div>
                                <h3 class="h5 text-uppercase"><a href="{{ $dish->url }}">{{ $dish->name }}</a></h3>
                                <div class="text desc">{{ Str::limit($dish->description, 80) }}</div>
                                <div class="price">{{ $dish->price_formatted }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($shortcode->show_menu_button !== 'no' && $shortcode->menu_button_url && $shortcode->menu_button_text)
                <div class="lower-link-box text-center">
                    <a
                        href="{{ $shortcode->menu_button_url }}"
                        class="theme-btn btn-style-two clearfix"
                    >
                        <span class="btn-wrap">
                            <span class="text-one">{{ $shortcode->menu_button_text }}</span>
                            <span class="text-two">{{ $shortcode->menu_button_text }}</span>
                        </span>
                    </a>
                </div>
            @endif

        </div>
    </div>
</section>
