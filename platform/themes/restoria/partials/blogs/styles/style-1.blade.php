<div class="row mt-5">
    @forelse($posts as $post)
        <div class="col-lg-4 col-md-6 mb-4">
            <article class="blog-post">
                @if ($post->image)
                    <div class="blog-post-image mb-3">
                        <a href="{{ $post->url }}">
                            {!! RvMedia::image($post->image, $post->name, 'medium', attributes: ['class' => 'img-fluid rounded']) !!}
                        </a>
                    </div>
                @endif
                <div class="blog-post-content">
                    <div class="post-meta mb-2">
                        <span class="date">{{ Theme::formatDate($post->created_at, 'F d, Y') }}</span>
                        @if ($post->categories->isNotEmpty())
                            <span class="mx-2">•</span>
                            <span class="category">
                                <a href="{{ $post->firstCategory->url }}">
                                    {{ $post->firstCategory->name }}
                                </a>
                            </span>
                        @endif
                    </div>
                    <h4 class="post-title mb-3">
                        <a href="{{ $post->url }}">{{ $post->name }}</a>
                    </h4>
                    <p class="post-excerpt">{{ Str::limit($post->description, 120) }}</p>
                    <a
                        href="{{ $post->url }}"
                        class="read-more"
                    >
                        {{ __('Read More') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12 text-center">
            <p>{{ __('No posts found.') }}</p>
        </div>
    @endforelse
</div>

@if ($posts instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $posts->total() > 0)
    <div class="row mt-5">
        <div class="col-12">
            {!! $posts->withQueryString()->links(Theme::getThemeNamespace('partials.pagination')) !!}
        </div>
    </div>
@endif
