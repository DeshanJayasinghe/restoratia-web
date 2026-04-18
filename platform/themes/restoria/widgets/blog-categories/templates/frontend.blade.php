@if ($categories->isNotEmpty())
    @if ($sidebar == 'blog_sidebar')
        <div
            class="categories_block bg_box"
            data-aos="fade-up"
            data-aos-duration="1500"
        >
            @if ($config['name'])
                <h6>{{ $config['name'] }}</h6>
            @endif
            <ul>
                @foreach ($categories as $category)
                    <li>
                        <a
                            href="{{ $category->url }}"
                            class="cat"
                        >{{ $category->name }}</a>
                        @if ($config['display_posts_count'] === 'yes')
                            <span>({{ number_format($category->posts_count ?: 0) }})</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <aside class="widget widget--transparent">
            @if ($config['name'])
                <div class="widget__header">
                    <h3 class="widget__title">{{ $config['name'] }}</h3>
                </div>
            @endif
            <div class="widget__content">
                <ul class="list list--fadeIn">
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ $category->url }}">{{ $category->name }}</a>
                            @if ($config['display_posts_count'] === 'yes')
                                <span>({{ number_format($category->posts_count ?: 0) }})</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    @endif
@endif
