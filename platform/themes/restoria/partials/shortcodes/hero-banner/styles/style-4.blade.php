<div class="hero-wrapper">
    <div class="hero-section hero-section-style-4">
        @php
            $categories = collect();
            if (is_plugin_active('restaurant') && $shortcode->category_ids) {
                $categoryIds = Shortcode::fields()->getIds('category_ids', $shortcode);
                $categories = \Botble\Restaurant\Models\MenuCategory::query()
                    ->wherePublished()
                    ->whereIn('id', $categoryIds)
                    ->with('slugable')
                    ->orderBy('order')
                    ->get();
            }

            $totalCategories = $categories->count() ?: 3;
        @endphp

        @if ($totalCategories)
            @foreach ($categories as $index => $category)
                <div class="hero-col">
                    <div
                        class="hero-bg"
                        style="background-image: url('{{ RvMedia::getImageUrl($category->image, 'medium') }}');"
                    ></div>
                    <div class="lower-link-box hero-button">
                        <a
                            href="{{ $category->url ?: '#' }}"
                            class="theme-btn btn-style-two clearfix"
                        >
                            <span class="btn-wrap">
                                <span class="text-one">{{ __('View Menu') }}</span>
                                <span class="text-two">{{ __('View Menu') }}</span>
                            </span>
                        </a>
                    </div>
                </div>

                @if ($index < $categories->count() - 1)
                    <div class="vertical-line"></div>
                @endif
            @endforeach
        @else
            @for ($i = 1; $i <= 3; $i++)
                @if ($shortcode->{"hero_image_{$i}"})
                    <div class="hero-col">
                        <div
                            class="hero-bg"
                            style="background-image: url('{{ RvMedia::getImageUrl($shortcode->{"hero_image_{$i}"}) }}');"
                        ></div>
                        <div class="lower-link-box hero-button">
                            <a
                                href="{{ $shortcode->{"hero_link_{$i}"} ?: '#' }}"
                                class="theme-btn btn-style-two clearfix"
                            >
                                <span class="btn-wrap">
                                    <span class="text-one">{{ __('View Menu') }}</span>
                                    <span class="text-two">{{ __('View Menu') }}</span>
                                </span>
                            </a>
                        </div>
                    </div>

                    @if ($i < 3 && $shortcode->{'hero_image_' . ($i + 1)})
                        <div class="vertical-line"></div>
                    @endif
                @endif
            @endfor
        @endif

        <!-- Hero titles -->
        <div class="hero-titles">
            @if ($categories->count())
                @foreach ($categories as $category)
                    <div class="hero-title">{{ $category->name }}</div>
                @endforeach
            @else
                @for ($i = 1; $i <= 3; $i++)
                    @if ($shortcode->{"hero_title_{$i}"})
                        <div class="hero-title">{{ $shortcode->{"hero_title_{$i}"} }}</div>
                    @endif
                @endfor
            @endif
        </div>
    </div>
</div>

@if ($shortcode->book_table_url)
    <section class="cta-section">
        <a
            href="{{ $shortcode->book_table_url }}"
            class="book-btn"
        >
            <span class="icon">
                <img
                    src="{{ Theme::asset()->url('images/resource/book-icon-1.png') }}"
                    alt="{{ __('Book a Table') }}"
                    title="{{ __('Book a Table') }}"
                >
            </span>
        </a>
    </section>
@endif
