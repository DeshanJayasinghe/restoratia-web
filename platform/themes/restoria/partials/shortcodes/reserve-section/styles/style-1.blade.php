<section class="fluid-section reserve-section splitscreen">
    <div class="outer-container">
        <div class="outer-box">
            <div class="row clearfix">
                <div class="reserv-col col-lg-6 col-md-12 col-sm-12">
                    <div class="inner">
                        <div class="title-box centered">
                            @if ($shortcode->subtitle)
                                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                            @endif
                            @if ($shortcode->title)
                                <h2>{{ $shortcode->title }}</h2>
                            @endif
                            @php
                                $bookingPhone = theme_option('booking_phone');
                            @endphp
                            @if ($shortcode->booking_text || $bookingPhone)
                                <div class="request-info">
                                    @if ($shortcode->booking_text)
                                        {{ $shortcode->booking_text }}
                                    @endif
                                    @if ($bookingPhone)
                                        <a href="tel:{{ $bookingPhone }}">{{ $bookingPhone }}</a> {{ __('or fill out the order form') }}
                                    @endif
                                </div>
                            @endif
                        </div>

                        @if (is_plugin_active('restaurant'))
                            <div class="default-form reservation-form">
                                {!! $form->renderForm() !!}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="graphic-col col-lg-6 col-md-12 col-sm-12">
                    <div class="inner">
                        <div class="content-box">
                            <div class="video-image">
                                @if ($shortcode->video_image)
                                    <img
                                        src="{{ RvMedia::getImageUrl($shortcode->video_image) }}"
                                        alt="{{ __('Restaurant video') }}"
                                    >
                                @endif
                                @if ($shortcode->video_url)
                                    <div class="play-btn">
                                        <a
                                            href="{{ $shortcode->video_url }}"
                                            class="lightbox-image theme-btn"
                                            aria-label="{{ __('Play video') }}"
                                        >
                                            <span class="icon fal fa-play" aria-hidden="true"><i class="ripple"></i></span>
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <div class="desc">
                                @if ($shortcode->visit_title)
                                    <h3 class="h5 text-uppercase">{{ $shortcode->visit_title }}</h3>
                                @endif
                                <div class="text">
                                    @if ($shortcode->restaurant_address)
                                        {{ $shortcode->restaurant_address }} <br><br>
                                    @endif
                                    @if ($shortcode->lunch_time)
                                        <span class="info-ttl">{{ __('Lunch Time') }}</span> -
                                        {{ $shortcode->lunch_time }} <br>
                                    @endif
                                    @if ($shortcode->dinner_time)
                                        <span class="info-ttl dinner">{{ __('Dinner Time') }}</span> -
                                        {{ $shortcode->dinner_time }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if ($shortcode->background_image)
                            <div
                                class="graphic-layer"
                                style="background-image: url({{ RvMedia::getImageUrl($shortcode->background_image) }});"
                            ></div>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
