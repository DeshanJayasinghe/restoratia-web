<section class="image-gallery image-gallery-style-2 section-kt">
    <div class="auto-container">
        <div class="title-box centered">
            @if ($shortcode->subtitle)
                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
            @endif
            @if ($shortcode->title)
                <h2>{{ $shortcode->title }}</h2>
            @endif
        </div>
    </div>

    <div class="carousel-box">
        <div class="auto-container">
            <div class="image-gallery-slider owl-theme owl-carousel">
                @if (isset($galleries) && $galleries->isNotEmpty())
                    @foreach ($galleries as $gallery)
                        <div class="gallery-block">
                            <div class="image position-relative">
                                <a
                                    href="{{ $gallery->url }}"
                                    class="d-block position-static"
                                >
                                    @if ($gallery->image)
                                        <img
                                            src="{{ RvMedia::getImageUrl($gallery->image, 'rectangle') }}"
                                            alt="{{ $gallery->name }}"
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
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</section>
