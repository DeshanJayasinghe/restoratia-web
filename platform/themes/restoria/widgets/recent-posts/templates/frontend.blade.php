@if ($posts->isNotEmpty())
    @if ($sidebar == 'footer_sidebar')
        <div class="col-lg-3 col-md-3 col-sm-6 col-12">
            <div class="widget widget--transparent widget__footer">
                @if ($config['name'])
                    <div class="widget__header">
                        <h3 class="widget__title">{{ $config['name'] }}</h3>
                    </div>
                @endif
                <div class="widget__content">
                    <ul class="list list--light list--fadeIn">
                        @foreach ($posts as $post)
                            <li>
                                <a
                                    href="{{ $post->url }}"
                                    title="{{ $post->name }}"
                                    data-number-line="2"
                                >{{ $post->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @elseif ($sidebar == 'blog_sidebar')
        <div
            class="recent_post_block bg_box"
            data-aos="fade-up"
            data-aos-duration="1500"
        >
            @if ($config['name'])
                <h6>{{ $config['name'] }}</h6>
            @endif
            <ul class="recent_blog_list">
                @foreach ($posts as $post)
                    <li>
                        <a href="{{ $post->url }}">
                            @if ($post->image)
                                <div class="img">
                                    {!! RvMedia::image($post->image, $post->name, 'thumb') !!}
                                </div>
                            @endif
                            <div class="text">
                                <p>{{ $post->name }}</p>
                                <span>{{ $post->created_at->format('F d, Y') }}</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="widget widget__recent-post">
            @if ($config['name'])
                <div class="widget__header">
                    <h3 class="widget__title">{{ $config['name'] }}</h3>
                </div>
            @endif
            <div class="widget__content">
                <ul>
                    @foreach ($posts as $post)
                        <li>
                            <article class="post post__widget clearfix">
                                <div class="post__thumbnail">
                                    {{ RvMedia::image($post->image, $post->name, 'thumb') }}
                                    <a
                                        href="{{ $post->url }}"
                                        title="{{ $post->name }}"
                                        class="post__overlay"
                                    ></a>
                                </div>
                                <header class="post__header">
                                    <h4 class="post__title text-truncate-2"><a
                                            href="{{ $post->url }}"
                                            title="{{ $post->name }}"
                                            data-number-line="2"
                                        >{{ $post->name }}</a></h4>
                                    <div class="post__meta"><span
                                            class="post__created-at">{{ Theme::formatDate($post->created_at) }}</span>
                                    </div>
                                </header>
                            </article>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
@endif
