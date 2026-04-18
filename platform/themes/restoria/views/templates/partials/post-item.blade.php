<div class="blog_panel" data-aos="fade-up" data-aos-duration="1500">
    @if($post->image)
        <div class="main_img">
            <a href="{{ $post->url }}">
                {!! RvMedia::image($post->image, $post->name, 'medium') !!}
            </a>
        </div>
    @endif
    <div class="blog_info">
        <ul>
            <li>{{ $post->created_at->format('d F, Y') }}</li>
            <li>{{ __('By: :author', ['author' => $post->author->name ?? __('Admin')]) }}</li>
            @if($post->categories->isNotEmpty())
                <li><a href="{{ $post->categories->first()->url }}">{{ $post->categories->first()->name }}</a></li>
            @endif
        </ul>
        <h4><a href="{{ $post->url }}">{{ $post->name }}</a></h4>
        <p>{{ Str::limit($post->description ?: strip_tags($post->content), 150) }}</p>
        <div class="link-box">
            <a href="{{ $post->url }}" class="theme-btn btn-style-two clearfix">
                <span class="btn-wrap">
                    <span class="text-one">{{ __('read more') }}</span>
                    <span class="text-two">{{ __('read more') }}</span>
                </span>
            </a>
        </div>
    </div>
</div>
