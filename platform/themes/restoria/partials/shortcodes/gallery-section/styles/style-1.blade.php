<section class="gallery-section section-kt ig-post-section">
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
            @if (isset($galleries) && $galleries->isNotEmpty())
                @foreach ($galleries as $index => $gallery)
                    <div class="gallery-block col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div
                            class="gallery-item wow fadeInUp"
                            data-wow-duration="1500ms"
                            data-wow-delay="{{ $index * 100 }}ms"
                        >
                            <div class="gallery-image position-relative">
                                <a
                                    href="{{ $gallery->url }}"
                                    class="d-block position-static"
                                >
                                    @if ($gallery->image)
                                        <img
                                            src="{{ RvMedia::getImageUrl($gallery->image, 'medium') }}"
                                            alt="{{ $gallery->name }}"
                                            class="img-fluid"
                                        >
                                    @endif
                                    <div class="gallery-overlay">
                                        <div class="gallery-content">
                                            <div class="gallery-name-backdrop">
                                                <h4 class="gallery-name">{{ $gallery->name }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        @if ($shortcode->show_view_more_button !== 'no' && $shortcode->view_more_url && $shortcode->view_more_text)
            <div class="lower-link-box text-center mt-5">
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
