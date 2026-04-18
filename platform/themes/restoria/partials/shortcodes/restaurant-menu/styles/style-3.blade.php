@if (isset($featuredCategories) && $featuredCategories->isNotEmpty())
    @foreach ($featuredCategories as $index => $category)
        @if ($category->items->isNotEmpty())
            <section class="menu-one {{ $index % 2 == 1 ? 'alternate' : '' }} section-kt">
                <div class="auto-container">
                    <div class="row clearfix">
                        <div class="image-col col-lg-6 col-md-12 col-sm-12">
                            <div class="inner">
                                <div class="vertical-title">{{ $category->subtitle ?? $category->name }}</div>
                                <div class="image">
                                    @if ($category->image)
                                        {!! RvMedia::image($category->image, $category->name) !!}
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
                                                <div class="price"><span>{{ $item->price_formatted }}</span></div>
                                            </div>
                                            <div class="text desc"><a
                                                    href="{{ $item->url }}">{{ $item->description }}</a></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endforeach
@endif
