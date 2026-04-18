<section class="galleries-list-page section-kt pt-50 pb-100">
    <div class="auto-container">
        @if(isset($page) && $page->description)
            <div class="section-header text-center mb-5">
                <div class="ck-content">
                    {!! BaseHelper::clean($page->description) !!}
                </div>
            </div>
        @endif

        @if (isset($galleries) && $galleries->isNotEmpty())
            <div class="galleries-grid">
                @foreach ($galleries as $gallery)
                    @php
                        $galleryMeta = gallery_meta_data($gallery);
                        $imageCount = count($galleryMeta);
                    @endphp
                    <div class="gallery-card">
                        <div class="gallery-card-inner">
                            <div class="gallery-thumbnail">
                                <a href="{{ $gallery->url }}">
                                    {!! RvMedia::image($gallery->image, $gallery->name, 'medium', attributes: ['class' => 'img-fluid']) !!}
                                    <div class="gallery-overlay">
                                        <div class="overlay-content">
                                            <span class="view-gallery">
                                                <i class="fas fa-images"></i>
                                                {{ __('View Gallery') }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                                @if($imageCount > 0)
                                    <div class="image-count">
                                        <i class="fas fa-camera"></i> {{ $imageCount }}
                                    </div>
                                @endif
                            </div>
                            <div class="gallery-info">
                                <h3 class="gallery-title">
                                    <a href="{{ $gallery->url }}">{{ $gallery->name }}</a>
                                </h3>
                                @if($gallery->description)
                                    <p class="gallery-description">
                                        {!! BaseHelper::clean(Str::limit(strip_tags($gallery->description), 100)) !!}
                                    </p>
                                @endif
                                <div class="gallery-meta">
                                    @if (trim($gallery->user->name))
                                        <span class="gallery-author">
                                            <i class="fas fa-user"></i> {{ $gallery->user->name }}
                                        </span>
                                    @endif
                                    @if($gallery->created_at)
                                        <span class="gallery-date">
                                            <i class="fas fa-calendar-alt"></i> {{ $gallery->created_at->format('M d, Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-galleries-found text-center py-5">
                <i class="fas fa-images" style="font-size: 60px; color: #ddd; margin-bottom: 20px; display: block;"></i>
                <h3>{{ __('No galleries found') }}</h3>
                <p class="text-muted">{{ __('There are no galleries available at this time.') }}</p>
            </div>
        @endif
    </div>
</section>
