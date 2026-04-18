<div class="footer-col info-col col-lg-6 col-md-12 col-sm-12">
    <div
        class="inner wow fadeInUp"
        data-wow-delay="0ms"
        data-wow-duration="1500ms"
    >
        <div class="content">
            @if ($config['show_logo'])
                <div class="logo">
                    <a
                        href="{{ BaseHelper::getHomePageUrl() }}"
                        title="{{ Theme::getSiteTitle() }}"
                    >
                        @if ($config['logo'])
                            {!! RvMedia::image(
                                $config['logo'],
                                Theme::getSiteTitle(),
                                attributes: ['style' => 'max-height: ' . ($config['logo_height'] ?: 35) . 'px;', 'title' => Theme::getSiteTitle()],
                            ) !!}
                        @elseif(Theme::getLogo())
                            {!! Theme::getLogoImage(['alt' => Theme::getSiteTitle(), 'title' => Theme::getSiteTitle()]) !!}
                        @endif
                    </a>
                </div>
            @endif

            @if ($config['show_contact_info'])
                <div class="info">
                    <h4 class="h6">{{ $config['contact_title'] }}</h4>
                    <ul>
                        @if ($address = $config['address'] ?: theme_option('restaurant_address'))
                            <li>{{ $address }}</li>
                        @endif
                        @if ($openingHours = $config['opening_hours'] ?: theme_option('opening_hours'))
                            <li>{{ $openingHours }}</li>
                        @endif
                        @if ($email = $config['email'] ?: theme_option('email'))
                            <li><a
                                    href="mailto:{{ $email }}">{{ $email }}</a>
                            </li>
                        @endif
                        @if ($phone = $config['phone'] ?: theme_option('booking_phone'))
                            <li><a href="tel:{{ $phone }}">{{ $config['booking_text'] }}
                                    : {{ $phone }}</a></li>
                        @endif
                    </ul>
                </div>
            @endif

            @if ($config['show_newsletter'] && is_plugin_active('newsletter'))
                <div class="separator"><span> </span> </div>
                <div class="newsletter">
                    <h4>{{ $config['newsletter_title'] }}</h4>
                    <div class="text">
                        {{ $config['newsletter_description'] }}
                    </div>
                    <div class="newsletter-form">
                        {!! \Botble\Newsletter\Forms\Fronts\NewsletterForm::create()
                            ->modify(
                                'submit',
                                'submit',
                                Botble\Base\Forms\FieldOptions\ButtonFieldOption::make()->label(
                                        '<span class="btn-wrap"><span class="text-one">' .
                                            __('subscribe') .
                                            '</span><span class="text-two">' .
                                            __('subscribe') .
                                            '</span></span>',
                                    )->cssClass('btn btn-primary theme-btn btn-style-one clearfix'),
                                true,
                            )
                            ->renderForm() !!}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
<div class="footer-col footer-image-col col-lg-3 col-md-6 col-sm-12">
    @if ($config['show_footer_image_1'] && ($footerImage1 = $config['footer_image_1']))
        <div class="footer-image">
            {!! RvMedia::image($footerImage1, __('Restaurant ambiance')) !!}
        </div>
    @endif
</div>
<div class="footer-col footer-image-col last col-lg-3 col-md-6 col-sm-12">
    @if ($config['show_footer_image_2'] && ($footerImage2 = $config['footer_image_2']))
        <div class="footer-image">
            {!! RvMedia::image($footerImage2, __('Restaurant interior')) !!}
        </div>
    @endif
</div>
