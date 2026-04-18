<!--Menu Section-->
@if (isset($featuredCategories) && $featuredCategories->isNotEmpty())
    @foreach ($featuredCategories as $index => $category)
        @if ($category->items->isNotEmpty())
            <section class="menu-two {{ $index % 2 == 1 ? 'alt-bg' : '' }} section-kt">
                <div class="auto-container">
                    <div class="title-box centered">
                        @if ($category->subtitle)
                            <div class="subtitle"><span>{{ $category->subtitle }}</span></div>
                        @endif
                        <h2>{{ $category->name }}</h2>
                    </div>
                    <div class="row clearfix">
                        @php
                            $itemsPerColumn = ceil($category->items->count() / 2);
                            $leftItems = $category->items->take($itemsPerColumn);
                            $rightItems = $category->items->skip($itemsPerColumn);
                        @endphp

                        <div class="menu-col col-lg-6 col-md-12 col-sm-12">
                            <div class="inner">
                                @foreach ($leftItems as $item)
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
                                                                <span class="s-info">{{ __('NEW') }}</span>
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

                        <div class="menu-col col-lg-6 col-md-12 col-sm-12">
                            <div class="inner">
                                @foreach ($rightItems as $item)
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
                                                                <span class="s-info">{{ __('NEW') }}</span>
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
