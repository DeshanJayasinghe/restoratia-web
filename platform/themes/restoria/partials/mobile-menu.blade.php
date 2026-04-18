<section class="hidden-bar">
    <!-- Hidden Bar Wrapper -->
    <div class="inner-box">
        <div class="cross-icon hidden-bar-closer"><span class="far fa-close"></span></div>
        <div class="logo-box"><a
                href="{{ BaseHelper::getHomePageUrl() }}"
                title="{{ Theme::getSiteTitle() }}"
            >
                @if (Theme::getLogo())
                    {!! Theme::getLogoImage(['alt' => Theme::getSiteTitle(), 'title' => Theme::getSiteTitle()]) !!}
                @else
                    <h2>{{ Theme::getSiteTitle() }}</h2>
                @endif
            </a></div>

        <!-- .Side-menu -->
        <div class="side-menu">
            {!! Menu::renderMenuLocation('main-menu', [
                'options' => ['class' => 'navigation clearfix'],
                'view' => 'menu',
            ]) !!}
        </div>
        <!-- /.Side-menu -->

        <div class="links-box clearfix">
            @if (theme_option('show_book_table_button', 'yes') == 'yes')
                <div class="clearfix">
                    <div class="link text-center">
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
                </div>
            @endif

            @if (is_plugin_active('language'))
                @php
                    $supportedLocales = Language::getSupportedLocales();
                    $languageDisplay = setting('language_display', 'all');
                    $showRelated = setting('language_show_default_item_if_current_version_not_existed', true);
                @endphp

                @if ($supportedLocales && count($supportedLocales) > 1)
                    <div class="mobile-language-switcher mt-4 mb-0">
                        <h5>{{ __('Language') }}</h5>
                        <div class="d-flex gap-3 justify-content-center flex-wrap">
                            @foreach ($supportedLocales as $localeCode => $properties)
                                @if ($localeCode === Language::getCurrentLocale())
                                    <span class="language-active">
                                    @if ($languageDisplay == 'all' || $languageDisplay == 'flag')
                                            {!! language_flag($properties['lang_flag']) !!}
                                        @endif
                                        {{ $properties['lang_name'] }}
                                </span>
                                @else
                                    <a href="{{ $showRelated ? Language::getLocalizedURL($localeCode) : url($localeCode) }}"
                                       class="language-link text-white">
                                        @if ($languageDisplay == 'all' || $languageDisplay == 'flag')
                                            {!! language_flag($properties['lang_flag']) !!}
                                        @endif
                                        {{ $properties['lang_name'] }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                        <div class="clearfix"></div>
                    </div>
                @endif
            @endif

            @if (is_plugin_active('restaurant') && ($currencies = get_all_currencies()) && $currencies->count() > 1)
                <div class="currency-switcher mt-4 text-center">
                    <h5>{{ __('Currency') }}</h5>
                    <div class="d-flex gap-3 justify-content-center">
                        @foreach ($currencies as $currency)
                            @if ($currency->getKey() === get_application_currency()->getKey())
                                <span class="currency-active">{{ $currency->symbol }} {{ $currency->title }}</span>
                            @else
                                <a href="{{ route('public.restaurant.currency.switch', $currency->title) }}" class="currency-link text-white">
                                    {{ $currency->symbol }} {{ $currency->title }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
