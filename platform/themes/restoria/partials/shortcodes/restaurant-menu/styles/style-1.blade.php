<!--Menu Section-->
<section class="menu-card-style-section section-kt">
    <div class="auto-container">
        <div class="menu-card-main">
            <div class="top-pattern"></div>
            <div class="title-box centered">
                <div class="title-badge">
                    <img
                        src="{{ Theme::asset()->url('images/resource/menu-title-badge.svg') }}"
                        alt="{{ $shortcode->title }}"
                        title="{{ $shortcode->title }}"
                    >
                </div>
                @if ($shortcode->title)
                    <h2>{{ $shortcode->title }}</h2>
                @endif
            </div>

            <!-- menu card corner images -->
            <img
                class="menu-card-corner top-left"
                src="{{ Theme::asset()->url('images/resource/menucard-corner-left-top.png') }}"
                alt="{{ __('Decorative corner ornament') }}"
            >
            <img
                class="menu-card-corner top-right"
                src="{{ Theme::asset()->url('images/resource/menucard-corner-right-top.png') }}"
                alt="{{ __('Decorative corner ornament') }}"
            >
            <img
                class="menu-card-corner bottom-left"
                src="{{ Theme::asset()->url('images/resource/menucard-corner-left-bottom.png') }}"
                alt="{{ __('Decorative corner ornament') }}"
            >
            <img
                class="menu-card-corner bottom-right"
                src="{{ Theme::asset()->url('images/resource/menucard-corner-right-bottom.png') }}"
                alt="{{ __('Decorative corner ornament') }}"
            >

            @if ($featuredCategories->isNotEmpty())
                @foreach ($featuredCategories as $index => $category)
                    @php
                        $classes = 'menu-card-style';
                        $rowClasses = 'row clearfix';
                        if ($index == 0) {
                            $classes .= ' alternate';
                        } elseif ($index == 2) {
                            $classes .= ' alternate last';
                        }
                    @endphp
                    <!-- menu box -->
                    <div class="{{ $classes }}">
                        <div class="{{ $rowClasses }}">
                            <div class="image-col col-lg-6 col-md-12 col-sm-12">
                                <div class="inner">
                                    <div class="image">
                                        @if ($category->image)
                                            {!! RvMedia::image($category->image, $category->name, 'large') !!}
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="menu-col col-lg-6 col-md-12 col-sm-12">
                                <div class="inner">
                                    <div class="title-box">
                                        <h3>{{ $category->name }}</h3>
                                    </div>

                                    @foreach ($category->items as $item)
                                        <!--Block-->
                                        <div class="dish-block">
                                            <div class="inner-box">
                                                <div class="title clearfix">
                                                    <div class="ttl clearfix">
                                                        <h4 class="h6 text-uppercase">
                                                            <a href="{{ $item->url }}">{{ $item->name }}
                                                                @if ($item->is_featured)
                                                                    <span class="s-info">{{ __('new') }}</span>
                                                                @endif
                                                            </a>
                                                        </h4>
                                                    </div>
                                                    <span class="menu-list-line"> </span>
                                                    <div class="price"><span>{{ $item->price_formatted }}</span></div>
                                                </div>
                                                <div class="text desc"><a href="{{ $item->url }}">{{ $item->description }}</a></div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif

            @if ($shortcode->menu_page_url && $shortcode->button_label)
                <div class="menu-view-link-btnbox text-center">
                    <a
                        href="{{ $shortcode->menu_page_url }}"
                        class="theme-btn btn-style-two clearfix"
                    >
                        <span class="btn-wrap">
                            <span class="text-one">{{ $shortcode->button_label }}</span>
                            <span class="text-two">{{ $shortcode->button_label }}</span>
                        </span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>
