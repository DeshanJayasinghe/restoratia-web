<!--Fluid Section-->
<section class="fluid-section alternate special-dish-slider">
    <div class="outer-container">
        <div class="row clearfix">
            <!--Col-->
            <div class="image-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                <div
                    class="inner wow fadeInLeft"
                    data-wow-duration="1500ms"
                    data-wow-delay="0ms"
                >
                    @if ($shortcode->background_image)
                        <div
                            class="image-layer"
                            style="background-image: url({{ RvMedia::getImageUrl($shortcode->background_image) }});"
                        ></div>
                        <div class="image">
                            {!! RvMedia::image($shortcode->background_image, __('Special Dishes')) !!}
                        </div>
                    @endif
                </div>
            </div>

            <!--Col-->
            <div class="content-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                <div
                    class="inner clearfix wow fadeInRight"
                    data-wow-duration="1500ms"
                    data-wow-delay="0ms"
                >

                    <!-- standard title -->
                    <div class="title-box centered onlyfor-sm">
                        @if ($shortcode->subtitle)
                            <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                        @endif
                        @if ($shortcode->title)
                            <h2>{{ $shortcode->title }}</h2>
                        @endif
                    </div>

                    <!-- vertical title -->
                    <div class="title-wrapper">
                        <div class="title-box special-title">
                            @if ($shortcode->title)
                                <h2>{{ $shortcode->title }}</h2>
                            @endif
                        </div>
                    </div>

                    <!--Special Offer Slider Section-->
                    @if (isset($dishes) && $dishes->isNotEmpty())
                        <div class="special-offer">
                            <div class="dish-gallery-slider dish-gallery-slider-style-2 owl-theme owl-carousel">
                                @foreach ($dishes as $index => $dish)
                                    <!--Slide Item-->
                                    <div class="offer-block-two {{ $index % 2 == 1 ? 'margin-top' : '' }}">
                                        <div class="inner-box">
                                            <div class="image">
                                                <a href="{{ $dish->url }}">
                                                    @if ($dish->image)
                                                        {!! RvMedia::image($dish->image, $dish->name) !!}
                                                    @endif
                                                </a>
                                            </div>
                                            @if ($dish->category && $dish->category->name)
                                                <div class="cat-name">{{ $dish->category->name }}</div>
                                            @endif
                                            <h5><a href="{{ $dish->url }}">{{ $dish->name }}</a></h5>
                                            <div class="text desc">{{ Str::limit($dish->description, 80) }}</div>
                                            <div class="price">{{ $dish->price_formatted }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
