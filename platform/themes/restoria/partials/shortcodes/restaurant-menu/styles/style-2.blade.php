<section class="special-offer-two section-kt">
    <div class="auto-container">
        @if ($shortcode->title)
            <div class="title-box centered">
                @if ($shortcode->subtitle)
                    <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                @endif
                <h2>{{ $shortcode->title }}</h2>
            </div>
        @endif

        @if (isset($featuredCategories) && $featuredCategories->isNotEmpty())
            @foreach ($featuredCategories as $category)
                @if ($category->items->isNotEmpty())
                    <div class="title-box centered mt-5">
                        <div class="subtitle"><span>{{ $category->subtitle ?? $category->name }}</span></div>
                        <h2>{{ $category->name }}</h2>
                    </div>
                    <div class="row clearfix">
                        @foreach ($category->items as $item)
                            <!--Item-->
                            <div class="offer-block-three col-xl-4 col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div
                                    class="inner-box special-box wow fadeInUp"
                                    data-wow-duration="1500ms"
                                    data-wow-delay="{{ $loop->index * 200 }}ms"
                                >
                                    <div class="image">
                                        <a href="{{ $item->url }}">
                                            @if ($item->image)
                                                {!! RvMedia::image($item->image, $item->name, 'medium') !!}
                                            @endif
                                        </a>
                                        @if ($item->is_featured)
                                            <span class="special-tag">{{ __('Popular') }}</span>
                                        @endif
                                    </div>
                                    <h5><a href="{{ $item->url }}">{{ $item->name }}</a></h5>
                                    <div class="text desc">{{ $item->description }}</div>
                                    <div class="price">{{ $item->price_formatted }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach
        @endif
    </div>
</section>
