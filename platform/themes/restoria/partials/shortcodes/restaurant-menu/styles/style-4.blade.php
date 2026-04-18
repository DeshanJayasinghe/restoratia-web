<section class="menu-section section-kt section-kt-2">
    <div class="auto-container">
        @if ($shortcode->title)
            <div class="title-box centered">
                <div class="title-badge"> <img src="{{ Theme::asset()->url('images/resource/menu-title-badge.svg') }}" alt="image" title="image"> </div>
                @if ($shortcode->subtitle)
                    <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                @endif
                <h2>{{ $shortcode->title }}</h2>
            </div>
        @endif

        @if (isset($featuredCategories) && $featuredCategories->isNotEmpty())
            <div class="tabs-box menu-tabs">
                <div class="buttons">
                    <ul class="tab-buttons clearfix">
                        @foreach ($featuredCategories as $index => $category)
                            <li
                                class="tab-btn {{ $index === 0 ? 'active-btn' : '' }}"
                                data-tab="#tab-{{ $category->id }}"
                            >
                                <span>{{ $category->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="tabs-content">
                    @foreach ($featuredCategories as $index => $category)
                        <!--Tab-->
                        <div
                            class="tab {{ $index === 0 ? 'active-tab' : '' }}"
                            id="tab-{{ $category->id }}"
                        >
                            <div class="row clearfix">
                                <div class="menu-col col-xl-6 col-lg-12 col-md-12 col-sm-12">
                                    <div class="inner">
                                        @foreach ($category->items->take(ceil($category->items->count() / 2)) as $item)
                                            <!--Block-->
                                            <div class="dish-block">
                                                <div class="inner-box">
                                                    <div class="dish-image">
                                                        <a href="{{ $item->url }}">
                                                            @if ($item->image)
                                                                {!! RvMedia::image($item->image, $item->name, 'medium') !!}
                                                            @endif
                                                        </a>
                                                    </div>
                                                    <div class="title clearfix">
                                                        <div class="ttl clearfix">
                                                            <h6>
                                                                <a href="{{ $item->url }}">
                                                                    {{ $item->name }}
                                                                    @if ($item->is_featured)
                                                                        <span class="s-info">{{ __('New') }}</span>
                                                                    @endif
                                                                </a>
                                                            </h6>
                                                        </div>
                                                        <span class="menu-list-line"> </span>
                                                        <div class="price">
                                                            <span>{{ $item->price_formatted }}</span></div>
                                                    </div>
                                                    <div class="text desc"><a
                                                            href="{{ $item->url }}">{{ $item->description }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="menu-col img-col col-xl-6 col-lg-12 col-md-12 col-sm-12">
                                    <div class="inner">
                                        <div class="image">
                                            @if ($category->image)
                                                {!! RvMedia::image($category->image, $category->name) !!}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($shortcode->button_url && $shortcode->button_label)
                <div class="open-timing">
                    @if ($shortcode->opening_hours)
                        <div class="hours">{!! BaseHelper::clean($shortcode->opening_hours) !!}</div>
                    @endif
                    <div class="link-box">
                        <a
                            href="{{ $shortcode->button_url }}"
                            class="theme-btn btn-style-two clearfix"
                        >
                            <span class="btn-wrap">
                                <span class="text-one">{{ $shortcode->button_label }}</span>
                                <span class="text-two">{{ $shortcode->button_label }}</span>
                            </span>
                        </a>
                    </div>
                </div>
            @endif
        @endif
    </div>
</section>
