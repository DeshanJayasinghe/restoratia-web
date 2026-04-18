@php
    Theme::set('hideBreadcrumb', true);
@endphp

{!! apply_filters('ads_render', null, 'menu_item_before', ['class' => 'my-2 text-center']) !!}

<section class="blog_detail_section section-kt" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="200">
    <div class="auto-container">
        <div class="blog_inner_pannel">
            <div class="blog_info info" data-aos="fade-up" data-aos-duration="2000">
                <ul>
                    @if ($menuItem->category)
                        <li><a href="{{ $menuItem->category->url }}">{{ $menuItem->category->name }}</a></li>
                    @endif
                    @if ($menuItem->calories)
                        <li><i class="fa fa-fire"></i> {{ $menuItem->calories }} {{ __('Calories') }}</li>
                    @endif
                    @if ($menuItem->has_discount)
                        <li class="discount-badge">-{{ $menuItem->discount_percentage }}% {{ __('OFF') }}</li>
                    @endif
                </ul>

                <h1>
                    {{ $menuItem->name }}
                    @if ($menuItem->is_featured)
                        <span class="s-info">{{ __('NEW') }}</span>
                    @endif
                </h1>

                <div class="price-info mt-3">
                    @if ($menuItem->has_discount)
                        <span class="original-price">{{ $menuItem->price_formatted }}</span>
                        <span class="sale-price h3">{{ $menuItem->sale_price_formatted }}</span>
                    @else
                        <span class="price h3">{{ $menuItem->price_formatted }}</span>
                    @endif
                </div>
            </div>

            @if($menuItem->image)
            <div class="main_img text-center" style="padding: 20px 0;">
                {!! RvMedia::image($menuItem->image, $menuItem->name, 'medium', attributes: ['class' => 'img-fluid', 'style' => 'max-width: 300px; height: auto;']) !!}
            </div>
            @endif

            @if($menuItem->description)
            <div class="info" data-aos="fade-up" data-aos-duration="1500">
                <h3>{{ __('Description') }}</h3>
                <div class="ck-content">
                    <p>{!! BaseHelper::clean($menuItem->description) !!}</p>
                </div>
            </div>
            @endif

            <div class="info" data-aos="fade-up" data-aos-duration="1500">
                @if ($menuItem->ingredients)
                    <h3>{{ __('Ingredients') }}</h3>
                    <div class="ck-content">
                        <p>{{ $menuItem->ingredients }}</p>
                    </div>
                @endif
            </div>

            <div class="info" data-aos="fade-up" data-aos-duration="1500">
                <h3>{{ __('Dietary Information') }}</h3>
                <div class="dietary-badges">
                    @if ($menuItem->is_vegetarian)
                        <span class="dietary-badge vegetarian">
                            <i class="fa fa-leaf"></i>
                            {{ __('Vegetarian') }}
                        </span>
                    @endif
                    @if ($menuItem->is_vegan)
                        <span class="dietary-badge vegan">
                            <i class="fa fa-seedling"></i>
                            {{ __('Vegan') }}
                        </span>
                    @endif
                    @if ($menuItem->is_gluten_free)
                        <span class="dietary-badge gluten-free">
                            <i class="fa fa-wheat-awn-circle-exclamation"></i>
                            {{ __('Gluten Free') }}
                        </span>
                    @endif
                    @if (!$menuItem->is_vegetarian && !$menuItem->is_vegan && !$menuItem->is_gluten_free)
                        <p>{{ __('No specific dietary restrictions') }}</p>
                    @endif
                </div>
            </div>

            <div class="blog_authore" data-aos="fade-up" data-aos-duration="1500">
                <div>
                    <h6 class="mb-3">{{ __('Share this dish') }}</h6>
                    {!! Theme::renderSocialSharing($menuItem->url, $menuItem->name) !!}
                </div>
            </div>

            <div class="info" data-aos="fade-up" data-aos-duration="1500">
                <div class="reservation-cta">
                    @if ($bookingPhone = theme_option('booking_phone'))
                        <h3>{{ __('Make a Reservation') }}</h3>
                        <p>{{ __('Book your table now and enjoy this delicious dish in our restaurant!') }}</p>
                        <div class="phone mt-3">
                            <a href="tel:{{ $bookingPhone }}" class="theme-btn btn-style-one">
                                <span class="btn-title">
                                    <i class="fa fa-phone"></i> {{ $bookingPhone }}
                                </span>
                            </a>
                        </div>
                    @endif

                    @if ($openingHours = theme_option('opening_hours'))
                        <div class="opening-hours mt-4">
                            <h4>{{ __('Opening Hours') }}</h4>
                            <p>{{ $openingHours }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="info">{!! apply_filters(BASE_FILTER_PUBLIC_COMMENT_AREA, null, $menuItem) !!}</div>
        </div>
    </div>
</section>

@php
    $relatedItems = $menuItem->category ? $menuItem->category->menuItems->where('id', '!=', $menuItem->id)->take(3) : collect();
@endphp

@if($relatedItems->isNotEmpty())
    <section class="news-section section-kt">
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span>{{ __('More Delicious Options') }}</span></div>
                <h2>{{ __('Related Dishes') }}</h2>
            </div>
            <div class="row clearfix">
                @foreach($relatedItems as $index => $relatedItem)
                    <div class="news-block col-lg-4 col-md-6 col-sm-12">
                        <div
                            class="inner-box wow fadeInUp"
                            data-wow-duration="1500ms"
                            data-wow-delay="{{ $index * 300 }}ms"
                        >
                            <div class="image-box">
                                <div class="image {{ $index % 2 == 0 ? 'rounded' : '' }}">
                                    <a href="{{ $relatedItem->url }}">
                                        @if ($relatedItem->image)
                                            {!! RvMedia::image($relatedItem->image, $relatedItem->name, 'menu_featured') !!}
                                        @else
                                            <img src="{{ Theme::asset()->url('images/resource/featured-1.jpg') }}" alt="{{ $relatedItem->name }}">
                                        @endif
                                    </a>
                                </div>
                                <div class="over-content">
                                    @if ($relatedItem->has_discount)
                                        <div class="date">-{{ $relatedItem->discount_percentage }}<span>%</span></div>
                                    @endif
                                    @if ($menuItem->category)
                                        <div class="cat">{{ $menuItem->category->name }}</div>
                                    @endif
                                    <h4><a href="{{ $relatedItem->url }}">{{ Str::limit($relatedItem->name, 50) }}</a></h4>
                                    <div class="price mt-2">
                                        @if ($relatedItem->has_discount)
                                            <span class="original-price">{{ $relatedItem->price_formatted }}</span>
                                            <span>{{ $relatedItem->sale_price_formatted }}</span>
                                        @else
                                            <span>{{ $relatedItem->price_formatted }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($menuItem->category)
                <div class="text-center mt-4">
                    <a href="{{ $menuItem->category->url }}" class="theme-btn btn-style-one">
                        <span class="btn-title">{{ __('View All :category', ['category' => $menuItem->category->name]) }}</span>
                    </a>
                </div>
            @endif
        </div>
    </section>
@endif

@php
    $featuredItems = $menuItem->category ? $menuItem->category->menuItems->where('is_featured', true)->where('id', '!=', $menuItem->id)->take(3) : collect();
@endphp

@if($featuredItems->isNotEmpty())
    <section class="news-section section-kt">
        <div class="auto-container">
            <div class="title-box centered">
                <div class="subtitle"><span>{{ __('Chef\'s Special') }}</span></div>
                <h2>{{ __('Featured Dishes') }}</h2>
            </div>
            <div class="row clearfix">
                @foreach($featuredItems as $index => $featuredItem)
                    <div class="news-block col-lg-4 col-md-6 col-sm-12">
                        <div
                            class="inner-box wow fadeInUp"
                            data-wow-duration="1500ms"
                            data-wow-delay="{{ $index * 300 }}ms"
                        >
                            <div class="image-box">
                                <div class="image {{ $index % 2 == 1 ? 'rounded' : '' }}">
                                    <a href="{{ $featuredItem->url }}">
                                        @if ($featuredItem->image)
                                            {!! RvMedia::image($featuredItem->image, $featuredItem->name, 'menu_featured') !!}
                                        @else
                                            <img src="{{ Theme::asset()->url('images/resource/featured-1.jpg') }}" alt="{{ $featuredItem->name }}">
                                        @endif
                                    </a>
                                </div>
                                <div class="over-content">
                                    <div class="date">
                                        <span class="s-info">{{ __('FEATURED') }}</span>
                                    </div>
                                    @if ($menuItem->category)
                                        <div class="cat">{{ $menuItem->category->name }}</div>
                                    @endif
                                    <h4><a href="{{ $featuredItem->url }}">{{ Str::limit($featuredItem->name, 50) }}</a></h4>
                                    <div class="price mt-2">
                                        @if ($featuredItem->has_discount)
                                            <span class="original-price">{{ $featuredItem->price_formatted }}</span>
                                            <span>{{ $featuredItem->sale_price_formatted }}</span>
                                        @else
                                            <span>{{ $featuredItem->price_formatted }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{!! apply_filters('ads_render', null, 'menu_item_after', ['class' => 'my-2 text-center']) !!}
