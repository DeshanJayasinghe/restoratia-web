<!--Reservation Section-->
<section class="reserve-section style-two reserve-page-2 section-kt">
    <div class="auto-container">
        <div class="outer-box">
            <div class="row clearfix">
                <!-- Form -->
                <div class="reserv-col form-col col-lg-6 col-md-12 col-sm-12">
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

                <!-- image left -->
                <div class="reserv-col img-col col-lg-3 col-md-6 col-sm-12">
                    <div class="form-image">
                        @if ($shortcode->left_image)
                            {!! RvMedia::image($shortcode->left_image, __('Reservation')) !!}
                        @endif
                    </div>
                </div>

                <!-- image right -->
                <div class="reserv-col last img-col col-lg-3 col-md-6 col-sm-12">
                    <div class="form-image">
                        @if ($shortcode->right_image)
                            {!! RvMedia::image($shortcode->right_image, __('Reservation')) !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
