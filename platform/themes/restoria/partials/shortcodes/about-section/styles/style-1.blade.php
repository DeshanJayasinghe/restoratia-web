<!--About Section-->
<section class="about-section section-kt">
    <div class="container-fluid">
        <div class="title-box centered">
            @if ($shortcode->subtitle)
                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
            @endif

            @if ($shortcode->title)
                @php
                    $title = $shortcode->title;
                    
                    // Handle title highlights with images
                    for ($i = 1; $i <= 3; $i++) {
                        $highlight = $shortcode->{"title_highlight_{$i}"};
                        $image = $shortcode->{"title_image_{$i}"};
                        
                        if ($highlight) {
                            $replacement = '<span class="theme_color">';
                            if ($image) {
                                $replacement .= '<img src="' . RvMedia::getImageUrl($image) . '" alt="' . $highlight . '" title="' . $highlight . '"> ';
                            }
                            $replacement .= $highlight . '</span>';
                            
                            $title = str_replace($highlight, $replacement, $title);
                        }
                    }
                @endphp
                <h2>{!! BaseHelper::clean($title) !!}</h2>
            @endif
        </div>

        <div class="row clearfix">
            <!--Col-->
            <div class="text-col col-xl-3 col-lg-4 col-md-8 mx-auto">
                <div
                    class="inner wow fadeInLeft"
                    data-wow-duration="1500ms"
                    data-wow-delay="0ms"
                >

                    @if ($shortcode->description)
                        @php
                            $description = $shortcode->description;
                            if (!empty($shortcode->highlight_text)) {
                                $description = str_replace($shortcode->highlight_text, '<span class="theme_color">' . $shortcode->highlight_text . '</span>', $description);
                            }
                        @endphp
                        <div class="text">{!! BaseHelper::clean($description) !!}</div>
                    @endif

                    @if ($shortcode->button_url && $shortcode->button_label)
                        <div class="lower-link-box text-center">
                            <a
                                href="{{ $shortcode->button_url }}"
                                class="theme-btn btn-style-two clearfix"
                            >
                                <span class="btn-wrap">
                                    <span class="text-one">{{ $shortcode->button_label }}</span>
                                    <span class="text-two">{{ $shortcode->button_label }}</span>
                                </span>
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <!--Col-->
        <div class="image-col col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div
                class="inner wow fadeInRight"
                data-wow-duration="1500ms"
                data-wow-delay="0ms"
            >
                <div class="floating-images">
                    @if ($shortcode->image_1)
                        <div class="abt-image1 parallax-scene-1">
                            {!! RvMedia::image($shortcode->image_1, __('About our restaurant'), attributes: ['data-depth' => '0.50']) !!}
                        </div>
                    @endif

                    @if ($shortcode->image_2)
                        <div class="abt-image2 parallax-scene-2">
                            {!! RvMedia::image($shortcode->image_2, __('Restaurant atmosphere'), attributes: ['data-depth' => '0.50']) !!}
                        </div>
                    @endif

                    @if ($shortcode->image_3)
                        <div class="abt-image3 parallax-scene-3">
                            {!! RvMedia::image($shortcode->image_3, __('Our cuisine'), attributes: ['data-depth' => '0.90']) !!}
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>
</section>