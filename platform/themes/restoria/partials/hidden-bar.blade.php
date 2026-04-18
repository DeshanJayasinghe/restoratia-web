<section class="info-bar">
    <div class="inner-box">
        <div class="cross-icon"><span class="far fa-close"></span></div>

        {!! dynamic_sidebar('info_bar_sidebar') !!}

        @if (is_plugin_active('restaurant') && ($currencies = get_all_currencies()) && $currencies->count() > 1)
            <div class="separator"><span></span></div>
            <div class="currency-switcher mt-5">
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
</section>
