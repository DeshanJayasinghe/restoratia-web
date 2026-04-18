<!--Testimonials Section Style 2-->
<section class="testimonials-two section-kt">
    <div class="auto-container">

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
                <div class="testimonial-slider owl-theme owl-carousel">
                    @foreach ($testimonials as $testimonial)
                        <!--Slide Item-->
                        <div class="testi-block">
                            <div class="inner-box">
                                @if ($testimonial->rating)
                                    <div class="rating">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $testimonial->rating)
                                                <span class="fa fa-star"></span>
                                            @else
                                                <span class="far fa-star"></span>
                                            @endif
                                        @endfor
                                    </div>
                                @endif
                                <div class="text">{!! BaseHelper::clean($testimonial->content) !!}</div>
                                <div class="auth-info">
                                    @if ($testimonial->image)
                                        <div class="image">
                                            {!! RvMedia::image($testimonial->image, $testimonial->name) !!}
                                        </div>
                                    @endif
                                    <div class="auth-title">
                                        {{ $testimonial->name }}
                                        @if ($testimonial->company)
                                            - <span class="location">{{ $testimonial->company }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
