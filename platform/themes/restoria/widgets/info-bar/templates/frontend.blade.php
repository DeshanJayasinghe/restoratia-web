@if ($config['show_logo'])
    <div class="logo-box">
        <a
            href="{{ BaseHelper::getHomePageUrl() }}"
            title="{{ Theme::getSiteTitle() }}"
        >
            @if ($config['logo'])
                {!! RvMedia::image($config['logo'], Theme::getSiteTitle()) !!}
            @elseif(Theme::getLogo())
                {!! Theme::getLogoImage() !!}
            @else
                <h2>{{ Theme::getSiteTitle() }}</h2>
            @endif
        </a>
    </div>
@endif

<div class="content-box">
    @if ($config['show_about'] && ($aboutText = $config['about_text']))
        <h4 class="mb-2">{{ $config['about_title'] }}</h4>
        <div class="text mb-5">{{ $aboutText }}</div>
    @endif

    @if ($config['show_contact_info'])
        <h5>{{ $config['contact_title'] }}</h5>
        <ul class="info">
            @if ($address = $config['address'] ?: theme_option('restaurant_address'))
                <li>{{ $address }}</li>
            @endif
            @if ($phone = $config['phone'] ?: theme_option('booking_phone'))
                <li><a href="tel:{{ $phone }}">{{ $phone }}</a></li>
            @endif
            @if ($email = $config['email'] ?: theme_option('email'))
                <li><a href="mailto:{{ $email }}">{{ $email }}</a></li>
            @endif
        </ul>
    @endif

    @if ($config['show_social_links'] && ($socials = Theme::getSocialLinks()))
        <div class="separator"><span></span></div>
        <ul class="social_media">
            @foreach ($socials as $social)
                @continue(! $social->getUrl() || ! $social->getIconHtml())

                <li>
                    <a
                        {!! $social->getAttributes(['target' => '_blank']) !!}
                    >
                        {!! $social->getIconHtml() !!}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
