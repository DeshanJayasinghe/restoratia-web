<header class="main-header header-down">
    @if (theme_option('show_header_top', 'yes') == 'yes')
        <div class="header-top">
            <div class="auto-container">
                <div class="inner clearfix">
                    <div class="top-left clearfix">
                        <ul class="top-info clearfix">
                            @if ($address = theme_option('restaurant_address'))
                                <li><i class="icon far fa-map-marker-alt"></i> {{ $address }}</li>
                            @endif
                            @if ($hours = theme_option('opening_hours'))
                                <li><i class="icon far fa-clock"></i> {{ $hours }}</li>
                            @endif
                        </ul>
                    </div>
                    <div class="top-right clearfix">
                        <ul class="top-info clearfix">
                            @if ($phone = theme_option('booking_phone'))
                                <li><a href="tel:{{ $phone }}"><i class="icon far fa-phone"></i>
                                        {{ $phone }}</a></li>
                            @endif
                            @if ($email = theme_option('email'))
                                <li><a href="mailto:{{ $email }}"><i class="icon far fa-envelope"></i>
                                        {{ $email }}</a></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Header Upper -->
    <div class="header-upper">
        <div class="auto-container">
            <!-- Main Box -->
            <div class="main-box clearfix">
                <!--Logo-->
                <div class="logo-box">
                    <div class="logo">
                        <a
                            href="{{ BaseHelper::getHomePageUrl() }}"
                            title="{{ Theme::getSiteTitle() }}"
                        >
                            @if (Theme::getLogo())
                                {!! Theme::getLogoImage(['alt' => Theme::getSiteTitle(), 'title' => Theme::getSiteTitle()]) !!}
                            @else
                                <h2 style="margin: 0;">{{ Theme::getSiteTitle() }}</h2>
                            @endif
                        </a>
                    </div>
                </div>

                <div class="nav-box clearfix">
                    <!--Nav Outer-->
                    <div class="nav-outer clearfix">
                        <nav class="main-menu" role="navigation" aria-label="{{ __('Main navigation') }}">
                            {!! Menu::renderMenuLocation('main-menu', [
                                'options' => ['class' => 'navigation clearfix'],
                                'view' => 'menu',
                            ]) !!}
                        </nav>
                        <!-- Main Menu End-->
                    </div>
                    <!--Nav Outer End-->

                    <div class="links-box clearfix">
                        {!! Theme::partial('language-switcher') !!}

                        @if (theme_option('show_book_table_button', 'yes') == 'yes')
                            <div class="link link-btn">
                                <a
                                    href="{{ theme_option('book_table_url') }}"
                                    class="theme-btn btn-style-one clearfix"
                                >
                                    <span class="btn-wrap">
                                        <span class="text-one">{{ __('Book a Table') }}</span>
                                        <span class="text-two">{{ __('Book a Table') }}</span>
                                    </span>
                                </a>
                            </div>
                        @endif

                        <div class="link info-toggler">
                            <button class="info-btn" aria-label="{{ __('Open information panel') }}" aria-expanded="false">
                                <span class="hamburger">
                                    <span class="top-bun"></span>
                                    <span class="meat"></span>
                                    <span class="bottom-bun"></span>
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- Hidden Nav Toggler -->
                    <div class="nav-toggler">
                        <button class="hidden-bar-opener" aria-label="{{ __('Open navigation menu') }}" aria-expanded="false">
                            <span class="hamburger">
                                <span class="top-bun"></span>
                                <span class="meat"></span>
                                <span class="bottom-bun"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!--End Main Header -->

<div class="menu-backdrop"></div>

@include(Theme::getThemeNamespace('partials.mobile-menu'))

<div class="info-back-drop"></div>

@include(Theme::getThemeNamespace('partials.hidden-bar'))
