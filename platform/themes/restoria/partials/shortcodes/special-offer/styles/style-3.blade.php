<!--Special Offer Section Style 3 (We Offer Style)-->
<section class="we-offer-section section-kt">
    <!-- background text -->
    @if ($shortcode->background_text)
        <div class="bg-text">{{ $shortcode->background_text }}</div>
    @endif

    <div class="auto-container">
        @if ($shortcode->title || $shortcode->badge_image)
            <div class="title-box centered">
                @if ($shortcode->badge_image)
                    <div class="title-badge">
                        {!! RvMedia::image($shortcode->badge_image, __('Badge')) !!}
                    </div>
                @else
                    <div class="title-badge">
                        <img src="{{ Theme::asset()->url('images/resource/menu-title-badge.svg') }}" alt="badge" />
                    </div>
                @endif
                @if ($shortcode->title)
                    <h2>{{ $shortcode->title }}</h2>
                @endif
            </div>
        @endif

        @php
            $dishIds = Shortcode::fields()->getIds('dish_ids', $shortcode);
            $categories = null;
            
            // If category display mode is enabled, get categories instead of dishes
            if ($shortcode->display_mode === 'categories' && $shortcode->category_ids) {
                $categoryIds = Shortcode::fields()->getIds('category_ids', $shortcode);
                if ($categoryIds) {
                    $categories = \Botble\Restaurant\Models\MenuCategory::query()
                        ->whereIn('id', $categoryIds)
                        ->wherePublished()
                        ->with('slugable')
                        ->orderBy('order')
                        ->limit($shortcode->limit ?: 6)
                        ->get();
                }
            } else {
                // Get dishes for regular mode
                if ($dishIds) {
                    $dishes = \Botble\Restaurant\Models\Dish::query()
                        ->whereIn('id', $dishIds)
                        ->wherePublished()
                        ->limit($shortcode->limit ?: 6)
                        ->get();
                } else {
                    $dishes = \Botble\Restaurant\Models\Dish::query()
                        ->wherePublished()
                        ->orderBy('order')
                        ->limit($shortcode->limit ?: 6)
                        ->get();
                }
            }
        @endphp

        @if ($shortcode->display_mode === 'categories' && isset($categories) && $categories->isNotEmpty())
            <div class="row justify-content-center clearfix">
                @foreach ($categories as $index => $category)
                    <!--Block-->
                    <div class="offer-block col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <div
                            class="inner-box wow fadeInUp"
                            data-wow-duration="1500ms"
                            data-wow-delay="{{ $index * 300 }}ms"
                        >
                            <div class="image">
                                <a href="{{ $category->url }}">
                                    @if ($category->image)
                                        {!! RvMedia::image($category->image, $category->name) !!}
                                    @endif
                                </a>
                            </div>
                            <h3><a href="{{ $category->url }}">{{ $category->name }}</a></h3>
                            <div class="des">
                                {{ $category->description }}
                            </div>
                            <div class="more-link"><a href="{{ $category->url }}">{{ __('view menu') }}</a></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @elseif (isset($dishes) && $dishes->isNotEmpty())
            <div class="row justify-content-center clearfix">
                @foreach ($dishes as $index => $dish)
                    <!--Block-->
                    <div class="offer-block col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <div
                            class="inner-box wow fadeInUp"
                            data-wow-duration="1500ms"
                            data-wow-delay="{{ $index * 300 }}ms"
                        >
                            <div class="image">
                                <a href="{{ $dish->url }}">
                                    @if ($dish->image)
                                        {!! RvMedia::image($dish->image, $dish->name) !!}
                                    @endif
                                </a>
                            </div>
                            <h3><a href="{{ $dish->url }}">{{ $dish->name }}</a></h3>
                            <div class="des">
                                {{ $dish->description }}
                            </div>
                            @if ($dish->price)
                                <div class="price">{{ $dish->price_formatted }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>