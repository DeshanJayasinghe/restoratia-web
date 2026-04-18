@if (is_plugin_active('language'))
    @php
        $supportedLocales = Language::getSupportedLocales();

        if (empty($options)) {
            $options = [
                'before' => '',
                'lang_flag' => true,
                'lang_name' => true,
                'class' => '',
                'after' => '',
            ];
        }
    @endphp

    @if ($supportedLocales && count($supportedLocales) > 1)
        @php
            $languageDisplay = setting('language_display', 'all');
            $showRelated = setting('language_show_default_item_if_current_version_not_existed', true);
        @endphp

        @if (setting('language_switcher_display', 'dropdown') === 'dropdown')
            <div class="language-switcher-wrapper">
                <div class="language-dropdown">
                    <button
                        class="language-toggle"
                        id="language-switcher-dropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        @if (Arr::get($options, 'lang_flag', true) && ($languageDisplay == 'all' || $languageDisplay == 'flag'))
                            {!! language_flag(Language::getCurrentLocaleFlag(), Language::getCurrentLocaleName()) !!}
                        @endif
                        @if (Arr::get($options, 'lang_name', true) && ($languageDisplay == 'all' || $languageDisplay == 'name'))
                            <span class="lang-name">{{ Language::getCurrentLocaleName() }}</span>
                        @endif
                        <i class="fas fa-chevron-down ms-1"></i>
                    </button>

                    <ul
                        class="language-menu"
                        aria-labelledby="language-switcher-dropdown"
                    >
                        @foreach ($supportedLocales as $localeCode => $properties)
                            @if ($localeCode != Language::getCurrentLocale())
                                <li>
                                    <a
                                        class="language-item"
                                        href="{{ $showRelated ? Language::getLocalizedURL($localeCode) : url($localeCode) }}"
                                    >
                                        @if (Arr::get($options, 'lang_flag', true) && ($languageDisplay == 'all' || $languageDisplay == 'flag'))
                                            {!! language_flag($properties['lang_flag']) !!} <span
                                                class="ms-2">{{ $properties['lang_name'] }}</span>
                                        @endif
                                        @if (Arr::get($options, 'lang_name', true) && $languageDisplay == 'name')
                                            &nbsp;{{ $properties['lang_name'] }}
                                        @endif
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="language-switcher-list">
                @foreach ($supportedLocales as $localeCode => $properties)
                    @continue($localeCode === Language::getCurrentLocale())

                    <a
                        href="{{ Language::getSwitcherUrl($localeCode, $properties['lang_code']) }}"
                        class="language-link"
                    >
                        @if (Arr::get($options, 'lang_flag', true) && ($languageDisplay == 'all' || $languageDisplay == 'flag'))
                            {!! language_flag($properties['lang_flag'], $properties['lang_name']) !!}
                        @endif
                        @if (Arr::get($options, 'lang_name', true) && ($languageDisplay == 'all' || $languageDisplay == 'name'))
                            <span class="lang-name">{{ $properties['lang_name'] }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    @endif
@endif
