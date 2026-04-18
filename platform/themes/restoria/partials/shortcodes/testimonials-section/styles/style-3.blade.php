<!--Testimonials Section-->
<section class="testimonials-section testimonials-section-style-3 section-kt">
    <div class="auto-container">
        <div class="row clearfix">
            <!--content-->
            <div class="carousel-col col-xl-7 col-lg-7 col-md-12 col-sm-12">
                <div class="title-box centered">
                    @if ($shortcode->subtitle)
                        <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                    @endif
                    @if ($shortcode->title)
                        <h2>{{ $shortcode->title }}</h2>
                    @endif
                </div>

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
                                        @if ($testimonial->image)
                                            <div class="image">
                                                {!! RvMedia::image($testimonial->image, $testimonial->name, 'thumb') !!}
                                            </div>
                                        @endif
                                        @if ($testimonial->name)
                                            <div class="auth-title">{{ $testimonial->name }}</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!--image-->
            <div class="carousel-img-col col-xl-7 col-lg-7 col-md-12 col-sm-12">
                <div class="carousel-image">
                    @if ($shortcode->background_image)
                        <div class="image-layer" style="background-image: url({{ RvMedia::getImageUrl($shortcode->background_image) }});"></div>
                    @endif
                </div>
            </div>

        </div>

    </div>
</section>
