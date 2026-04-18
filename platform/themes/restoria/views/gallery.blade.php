<section class="gallery-page section-kt pt-50 pb-100">
    <div class="auto-container">
        @if($gallery->description)
            <div class="gallery-description text-center mb-5">
                <div class="ck-content">
                    {!! BaseHelper::clean($gallery->description) !!}
                </div>
            </div>
        @endif

        <div class="row clearfix">
            <div class="masonry-gallery" id="gallery-masonry">
                @foreach (gallery_meta_data($gallery) as $image)
                    @continue(! $image)

                    @php
                        $imageUrl = Arr::get($image, 'img');
                        $description = BaseHelper::clean(Arr::get($image, 'description', ''));
                    @endphp

                    <div class="masonry-item">
                        <a href="{{ RvMedia::getImageUrl($imageUrl) }}"
                           class="fancybox"
                           data-fancybox="gallery"
                           data-caption="{{ $description }}">
                            {!! RvMedia::image($imageUrl, $description ?: 'Gallery Image', attributes: ['class' => 'img-fluid']) !!}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-5">
            {!! apply_filters(BASE_FILTER_PUBLIC_COMMENT_AREA, null, $gallery) !!}
        </div>
    </div>
</section>

