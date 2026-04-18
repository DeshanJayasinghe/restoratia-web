<!--Contact Info Section-->
<section class="contact-page section-kt">
    <!--Location form Section-->
    <div class="auto-container">
        <div class="c-page-form-box">
            <div class="row clearfix">

                <!--form image Section-->
                <div class="loc-block info-block col-lg-5 col-md-12 col-sm-12">
                    @if ($shortcode->contact_image)
                        <div class="contact-image">
                            {!! RvMedia::image($shortcode->contact_image, __('Contact Image')) !!}
                        </div>
                    @endif

                    @if ($shortcode->visit_title)
                        <h5>{{ $shortcode->visit_title }}</h5>
                    @endif

                    <div class="text">
                        @if ($address = $shortcode->address ?: theme_option('restaurant_address'))
                            {{ $address }}<br><br>
                        @endif

                        @if ($shortcode->lunch_time)
                            <span class="c-info-ttl">{{ __('Lunch Time') }}</span> - {{ $shortcode->lunch_time }}<br>
                        @endif

                        @if ($shortcode->dinner_time)
                            <span class="c-info-ttl">{{ __('Dinner Time') }}</span> -
                            {{ $shortcode->dinner_time }}<br><br>
                        @endif

                        @if ($bookingPhone = $shortcode->booking_phone ?: theme_option('booking_phone'))
                            <span class="more-link">{{ __('Booking') }}: <a
                                    href="tel:{{ $bookingPhone }}"
                                >{{ $bookingPhone }}</a></span><br>
                        @endif

                        @if ($email = $shortcode->email ?: theme_option('email'))
                            <span class="more-link">{{ __('Email') }}: <a
                                    href="mailto:{{ $email }}"
                                >{{ $email }}</a></span>
                        @endif
                    </div>
                </div>

                <!--Vertical line -->
                <div class="col-12 col-md-1 d-flex justify-content-center middle-line-wrapper">
                    <div class="middle-line-container">
                        <div class="dot top-dot"></div>
                        <div class="v-line"></div>
                        <div class="dot bottom-dot"></div>
                    </div>
                </div>

                <!--form Section-->
                <div class="loc-block col-lg-6 col-md-12 col-sm-12">
                    <div class="form-side">
                        <div class="title-box centered">
                            @if ($shortcode->subtitle)
                                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                            @endif

                            @if ($shortcode->title)
                                <h2>{{ $shortcode->title }}</h2>
                            @endif

                            @if ($shortcode->description)
                                <div class="text desc">{{ $shortcode->description }}</div>
                            @endif
                        </div>

                        <div class="default-form reservation-form contact-form-wrapper">
                            {!! \Botble\Contact\Forms\Fronts\ContactForm::create()
                                    ->modify(
                                        'submit',
                                        'submit',
                                        Botble\Base\Forms\FieldOptions\ButtonFieldOption::make()
                                            ->label(
                                                    '<span class="btn-wrap"><span class="text-one">' .
                                                        __('Send') .
                                                        '</span><span class="text-two">' .
                                                        __('Send') .
                                                        '</span></span>',
                                                )
                                            ->cssClass('btn btn-primary theme-btn btn-style-one clearfix'),
                                        true,
                                    )
                                    ->renderForm() !!}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
