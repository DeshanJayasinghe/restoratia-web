@if ($tags->isNotEmpty())
    @if ($sidebar == 'footer_sidebar')
        <div class="col-lg-3 col-md-3 col-sm-6 col-12">
            <div class="widget widget--transparent widget__footer widget__tags widget__tags--transparent">
                @if ($config['name'])
                    <div class="widget__header">
                        <h3 class="widget__title">{{ $config['name'] }}</h3>
                    </div>
                @endif
                <div class="widget__content">
                    <p>
                        @foreach ($tags as $tag)
                            <a
                                href="{{ $tag->url }}"
                                class="tag-link"
                            >{{ $tag->name }}</a>
                        @endforeach
                    </p>
                </div>
            </div>
        </div>
    @elseif ($sidebar == 'blog_sidebar')
        <div
            class="tags_block bg_box"
            data-aos="fade-up"
            data-aos-duration="1500"
        >
            @if ($config['name'])
                <h6>{{ $config['name'] }}</h6>
            @endif
            <ul>
                @foreach ($tags as $tag)
                    <li><a href="{{ $tag->url }}">{{ $tag->name }}</a></li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="widget widget__tags widget--transparent widget__tags--transparent">
            @if ($config['name'])
                <div class="widget__header">
                    <h3 class="widget__title">{{ $config['name'] }}</h3>
                </div>
            @endif
            <div class="widget__content">
                <p>
                    @foreach ($tags as $tag)
                        <a
                            href="{{ $tag->url }}"
                            class="tag-link"
                        >{{ $tag->name }}</a>
                    @endforeach
                </p>
            </div>
        </div>
    @endif
@endif
