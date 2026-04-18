<!--Reservation Section-->
<section class="reserve-section style-two reserve-page section-kt">
    @if ($shortcode->background_image)
        <div
            class="image-layer"
            style="background-image: url({{ RvMedia::getImageUrl($shortcode->background_image) }});"
        ></div>
    @endif
    <div class="auto-container">
        <div class="outer-box">
            <div class="row clearfix">
                <div class="reserv-col col-lg-8 col-md-12 col-sm-12 mx-auto">
                    <div class="inner">
                        <div class="title-box centered">
                            @if ($shortcode->subtitle)
                                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                            @endif
                            @if ($shortcode->title)
                                <h2>{{ $shortcode->title }}</h2>
                            @endif
                            @php
                                $bookingPhone = theme_option('booking_phone') ?: theme_option('hotline');
                            @endphp
                            @if ($shortcode->booking_text || $bookingPhone)
                                <div class="request-info">
                                    @if ($shortcode->booking_text)
                                        {{ $shortcode->booking_text }}
                                    @endif
                                    @if ($bookingPhone)
                                        <a href="tel:{{ $bookingPhone }}">{{ $bookingPhone }}</a>
                                    @endif
                                    {{ __('or fill out the order form') }}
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
            </div>
        </div>
    </div>
</section>
