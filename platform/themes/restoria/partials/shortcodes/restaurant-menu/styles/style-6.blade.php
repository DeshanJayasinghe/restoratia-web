@if (isset($featuredCategories) && $featuredCategories->isNotEmpty())
    <section class="menu-cat section-kt">
        <div class="auto-container">
            <div class="title-box centered">
                @if ($shortcode->subtitle)
                    <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                @endif
                @if ($shortcode->title)
                    <h2>{{ $shortcode->title }}</h2>
                @endif
            </div>

            <div class="row clearfix">
                @foreach ($featuredCategories as $category)
                    <!--Block-->
                    <div class="menucat-list menubg wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms" @if($bgImage = $category->image) style="--bg-image: url('{{ RvMedia::getImageUrl($bgImage) }}')" @endif>
                        <!--image-->
                        <div class="image-box">
                            @if ($category->image)
                                {!! RvMedia::image($category->image, $category->name) !!}
                            @endif
                        </div>

                        <!--data-->
                        <div class="data-colom">
                            <div class="title-box">
                                <h3>{{ $category->name }}</h3>
                            </div>
                            <span class="star">
                                <img src="{{ Theme::asset()->url('images/icons/star-element.svg') }}" alt="star">
                            </span>
                            <div class="arrow-btn">
                                <a href="{{ $category->url }}">
                                    <i class="fa-light fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
