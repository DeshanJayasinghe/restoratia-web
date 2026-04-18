<!--Recent Updates Section-->
<section class="news-section section-kt">
    <div class="auto-container">
        <div class="title-box centered">
            @if ($shortcode->subtitle)
                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
            @endif
            @if ($shortcode->title)
                <h2>{{ $shortcode->title }}</h2>
            @endif
        </div>

        <div class="row justify-content-center clearfix">
            @if ($posts->isNotEmpty())
                @foreach ($posts as $index => $post)
                    <div class="news-block col-lg-4 col-md-6 col-sm-12">
                        <div
                            class="inner-box wow fadeInUp"
                            data-wow-duration="1500ms"
                            data-wow-delay="{{ $index * 300 }}ms"
                        >
                            <div class="image-box">
                                <div class="image {{ $index % 2 == 0 ? 'rounded' : '' }}">
                                    <a href="{{ $post->url }}">
                                        @if ($post->image)
                                            {!! RvMedia::image($post->image, $post->name) !!}
                                        @endif
                                    </a>
                                </div>
                                <div class="over-content">
                                    <div class="date">{{ $post->created_at->format('d') }}
                                        <span>{{ $post->created_at->format('M | Y') }}</span></div>
                                    @if ($post->categories->isNotEmpty())
                                        <div class="cat">{{ $post->firstCategory->name }}</div>
                                    @endif
                                    <h4><a href="{{ $post->url }}">{{ Str::limit($post->name, 50) }}</a></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        @if ($shortcode->view_more_url && $shortcode->view_more_text)
            <div class="lower-link-box text-center">
                <a
                    href="{{ $shortcode->view_more_url }}"
                    class="theme-btn btn-style-two clearfix"
                >
                    <span class="btn-wrap">
                        <span class="text-one">{{ $shortcode->view_more_text }}</span>
                        <span class="text-two">{{ $shortcode->view_more_text }}</span>
                    </span>
                </a>
            </div>
        @endif

    </div>
</section>
