<!--Testimonials Section-->
<section class="testimonials-section section-kt">
    @if ($shortcode->background_image)
        <div
            class="image-layer"
            style="background-image: url({{ RvMedia::getImageUrl($shortcode->background_image) }});"
        ></div>
    @endif
    <div class="auto-container">
        <div class="title-box centered">
            @if ($shortcode->subtitle)
                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
            @endif
            @if ($shortcode->title)
                <h2>{{ $shortcode->title }}</h2>
            @endif
        </div>

        <div class="row clearfix align-items-center">

            <div class="state-col col-xl-3 col-lg-2 col-md-6 col-sm-6 col-xs-12 order-2 order-lg-1">
                @if ($shortcode->happy_customers)
                    <div class="value">{{ $shortcode->happy_customers }}</div>
                @endif
                @if ($shortcode->happy_customers_label)
                    <div class="label">{{ $shortcode->happy_customers_label }}</div>
                @endif
            </div>

            <div class="carousel-col col-xl-6 col-lg-8 col-md-12 col-sm-12 order-1 order-lg-2">
                <div class="carousel-box">
                    @if (isset($testimonials) && $testimonials->isNotEmpty())
                        <div class="testi-top owl-theme owl-carousel">
                            @foreach ($testimonials as $testimonial)
                                <div class="slide-item">
                                    <div class="slide-content">
                                        <div class="text quote-text">{!! BaseHelper::clean($testimonial->content) !!}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="thumbs-carousel-box">
                            <div class="testi-thumbs owl-theme owl-carousel">
                                @foreach ($testimonials as $testimonial)
                                    <div class="slide-item">
                                        <div class="image">
                                            @if ($testimonial->image)
                                                {!! RvMedia::image($testimonial->image, $testimonial->name) !!}
                                            @endif
                                        </div>
                                        <div class="auth-title">{{ $testimonial->name }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="rating-col col-xl-3 col-lg-2 col-md-6 col-sm-6 col-xs-12 order-3 order-lg-3">
                @if ($shortcode->rating)
                    <div class="value">{{ $shortcode->rating }}</div>
                @endif
                @if ($shortcode->rating_label)
                    <div class="label">{{ $shortcode->rating_label }}</div>
                @endif
            </div>
        </div>

    </div>
</section>
