{!! apply_filters('ads_render', null, 'post_list_before', ['class' => 'my-2 text-center']) !!}

<!-- Main Blog List Section Start-->
<section class="blog_list_section section-kt">
    <div class="auto-container">
        <div class="row">
            <!-- Blog Left Side -->
            <div class="col-lg-8">
                <div class="blog_left_side">
                    @foreach($posts as $post)
                        <!-- Blog post -->
                        <div class="blog_panel" data-aos="fade-up" data-aos-duration="1500">
                            @if($post->image)
                                <div class="main_img">
                                    <a href="{{ $post->url }}">
                                        {!! RvMedia::image($post->image, $post->name, 'rectangle') !!}
                                    </a>
                                </div>
                            @endif
                            <div class="blog_info">
                                <ul>
                                    <li>{{ $post->created_at->format('d F, Y') }}</li>
                                    <li>{{ __('By: :author', ['author' => $post->author->name ?? __('Admin')]) }}</li>
                                    @if($post->categories->isNotEmpty())
                                        <li><a href="{{ $post->firstCategory->url }}">{{ $post->firstCategory->name }}</a></li>
                                    @endif
                                </ul>
                                <h4><a href="{{ $post->url }}">{{ $post->name }}</a></h4>
                                <p>{{ Str::limit($post->description ?: strip_tags($post->content), 200) }}</p>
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
                    @endforeach

                    @if($posts->isEmpty())
                        <div class="blog_panel">
                            <div class="blog_info">
                                <h4>{{ __('No posts found') }}</h4>
                                <p>{{ __('There are no blog posts available at the moment.') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- blog Right Side -->
            <div class="col-lg-4">
                <div class="blog_right_side">
                    <!-- Search Blog -->
                    <div class="blog_search_block bg_box" data-aos="fade-up" data-aos-duration="1500">
                        <form action="{{ route('public.search') }}" method="GET">
                            <div class="form-group">
                                <div class="form_inner">
                                    <input type="text" name="q" class="form-control" placeholder="{{ __('Search...') }}" value="{{ BaseHelper::stringify(request()->query('q')) }}">
                                    <button type="submit" aria-label="{{ __('Search') }}"><i class="fa-light fa-magnifying-glass"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    @if(is_plugin_active('blog'))
                        {!! dynamic_sidebar('blog_sidebar') !!}
                    @endif
                </div>
            </div>
        </div>

        <!-- Pagination Block Start -->
        @if($posts->hasPages())
            <div class="pagination_block" data-aos="fade-up" data-aos-duration="1500">
                <div class="row">
                    <div class="col-lg-8">
                        <ul>
                            {{-- Previous Page Link --}}
                            @if ($posts->onFirstPage())
                                <li><span class="prev"><i class="fa-light fa-arrow-left"></i></span></li>
                            @else
                                <li><a href="{{ $posts->previousPageUrl() }}" class="prev"><i class="fa-light fa-arrow-left"></i></a></li>
                            @endif

                            {{-- Pagination Elements --}}
                            @php
                                $start = max(1, $posts->currentPage() - 2);
                                $end = min($posts->lastPage(), $posts->currentPage() + 2);
                            @endphp
                            @for ($page = $start; $page <= $end; $page++)
                                @if ($page == $posts->currentPage())
                                    <li><a href="#" class="active">{{ $page }}</a></li>
                                @else
                                    <li><a href="{{ $posts->url($page) }}">{{ $page }}</a></li>
                                @endif
                            @endfor

                            {{-- Next Page Link --}}
                            @if ($posts->hasMorePages())
                                <li><a href="{{ $posts->nextPageUrl() }}" class="next"><i class="fa-light fa-arrow-right"></i></a></li>
                            @else
                                <li><span class="next"><i class="fa-light fa-arrow-right"></i></span></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        @endif
        <!-- Pagination Block End -->
    </div>
</section>
<!-- Main Blog List Section End-->

{!! apply_filters('ads_render', null, 'post_list_after', ['class' => 'my-2 text-center']) !!}

