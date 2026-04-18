<div class="row mt-5">
    @forelse($posts as $post)
        <div class="col-12 mb-5">
            <article class="blog-post blog-post-list d-flex">
                @if ($post->image)
                    <div class="blog-post-image flex-shrink-0 me-4">
                        <a href="{{ $post->url }}">
                            {!! RvMedia::image(
                                $post->image,
                                $post->name,
                                'medium',
                                attributes: ['class' => 'img-fluid rounded', 'style' => 'width: 300px; height: 200px; object-fit: cover;'],
                            ) !!}
                        </a>
                    </div>
                @endif
                <div class="blog-post-content flex-grow-1">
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
                        @if ($post->author)
                            <span class="mx-2">•</span>
                            <span class="author">{{ __('By :name', ['name' => $post->author->name]) }}</span>
                        @endif
                    </div>
                    <h3 class="post-title mb-3">
                        <a href="{{ $post->url }}">{{ $post->name }}</a>
                    </h3>
                    <p class="post-excerpt mb-3">{{ Str::limit($post->description, 200) }}</p>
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
