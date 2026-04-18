<div class="loader-wrap">
    <div class="preloader">
        <div class="preloader-close">x</div>
        <div
            id="handle-preloader"
            class="handle-preloader"
        >
            <div class="animation-preloader">
                <div class="spinner"></div>
                <div class="txt-loading">
                    @php
                        $preloaderText = theme_option('preloader_text');
                        $text = $preloaderText ?: Theme::getSiteTitle();
                        $splitText = (bool) theme_option('preloader_split_text', true);
                    @endphp

                    @if ($splitText)
                        @php
                            $letters = str_split(strtoupper(substr($text, 0, 8)));
                        @endphp
                        @foreach ($letters as $letter)
                            <span
                                data-text-preloader="{{ $letter }}"
                                class="letters-loading"
                            >
                                {{ $letter }}
                            </span>
                        @endforeach
                    @else
                        <span
                            data-text-preloader="{{ strtoupper($text) }}"
                            class="letters-loading"
                        >
                            {{ strtoupper($text) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
