@php
    Theme::set('hideBreadcrumb', true);

    $postBreadcrumbImage = $post->getMetaData('breadcrumb_background', true);
    if ($postBreadcrumbImage) {
        Theme::set('breadcrumbBackgroundImage', $postBreadcrumbImage);
    }
@endphp

    {!! apply_filters('ads_render', null, 'post_before', ['class' => 'my-2 text-center']) !!}

    <!-- Blog Details Block Start-->
    <section class="blog_detail_section section-kt" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="200">
        <div class="auto-container">
            <div class="blog_inner_pannel">
                <div class="blog_info info" data-aos="fade-up" data-aos-duration="2000">
                    <ul>
                        <li>{{ $post->created_at->format('d F, Y') }}</li>
                        @if($post->author)
                            <li>{{ __('By: :author', ['author' => $post->author->name]) }}</li>
                        @endif
                        @if($post->categories->isNotEmpty())
                            <li><a href="{{ $post->firstCategory->url }}">{{ $post->firstCategory->name }}</a></li>
                        @endif
                    </ul>

                    @if($post->description)
                        <p>{!! BaseHelper::clean($post->description) !!}</p>
                    @endif
                </div>


                <div class="info" data-aos="fade-up" data-aos-duration="1500">
                    <div class="ck-content">
                        {!! BaseHelper::clean($post->content) !!}
                    </div>
                </div>

                @if ($post->tags->isNotEmpty())
                    <div class="info" data-aos="fade-up" data-aos-duration="1500">
                        <h3>{{ __('Tags') }}</h3>
                        <div class="tags-list">
                            @foreach($post->tags as $tag)
                                <a href="{{ $tag->url }}" class="tag-link">#{{ $tag->name }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="blog_authore" data-aos="fade-up" data-aos-duration="1500">
                    <div>
                        <h6 class="mb-3">{{ __('Share this') }}</h6>
                        {!! Theme::renderSocialSharing($post->url, $post->name) !!}
                    </div>
                </div>

                <div class="info">{!! apply_filters(BASE_FILTER_PUBLIC_COMMENT_AREA, null, $post) !!}</div>
            </div>
        </div>
    </section>

    @php
        $relatedPosts = get_related_posts($post->getKey(), 3);
    @endphp

    @if($relatedPosts->isNotEmpty())
        <section class="news-section section-kt">
            <div class="auto-container">
                <div class="title-box centered">
                    <div class="subtitle"><span>{{ __('recent updates') }}</span></div>
                    <h2>{{ __('Related Posts') }}</h2>
                </div>
                <div class="row clearfix">
                    @foreach($relatedPosts as $index => $relatedPost)
                        <div class="news-block col-lg-4 col-md-6 col-sm-12">
                            <div
                                class="inner-box wow fadeInUp"
                                data-wow-duration="1500ms"
                                data-wow-delay="{{ $index * 300 }}ms"
                            >
                                <div class="image-box">
                                    <div class="image {{ $index % 2 == 0 ? 'rounded' : '' }}">
                                        <a href="{{ $relatedPost->url }}">
                                            @if ($relatedPost->image)
                                                {!! RvMedia::image($relatedPost->image, $relatedPost->name) !!}
                                            @endif
                                        </a>
                                    </div>
                                    <div class="over-content">
                                        <div class="date">{{ Theme::formatDate($relatedPost->created_at, 'd') }}
                                            <span>{{ Theme::formatDate($relatedPost->created_at, 'M | Y') }}</span></div>
                                        @if ($relatedPost->categories->isNotEmpty())
                                            <div class="cat">{{ $relatedPost->firstCategory->name }}</div>
                                        @endif
                                        <h4><a href="{{ $relatedPost->url }}">{{ Str::limit($relatedPost->name, 50) }}</a></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {!! apply_filters('ads_render', null, 'post_after', ['class' => 'my-2 text-center']) !!}
