<!--Story Section-->
<section class="story-section home-page section-kt">
    @if ($shortcode->side_image)
        <!-- side image -->
        <div class="side-image storyside-img">
            {!! RvMedia::image($shortcode->side_image, __('Side decoration image'), 'full') !!}
        </div>
    @endif

    <div class="auto-container">
        <div class="title-box centered">
            @if ($shortcode->subtitle)
                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
            @endif

            @if ($shortcode->title)
                @php
                    $title = $shortcode->title;

                    for ($i = 1; $i <= 3; $i++) {
                        $highlight = $shortcode->{"title_highlight_{$i}"};
                        $image = $shortcode->{"title_image_{$i}"};

                        if ($highlight) {
                            $replacement = '<span class="theme_color">';
                            if ($image) {
                                $replacement .= ' <img src="' . RvMedia::getImageUrl($image) . '" alt="' . $highlight . '" title="' . $highlight . '"> ';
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
            <div class="text-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                <div class="inner wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="0ms">

                    @if ($shortcode->description)
                        <div class="text">{{ $shortcode->description }}</div>
                    @endif

                    @if ($shortcode->feature_1_icon || $shortcode->feature_1_title || $shortcode->feature_1_description)
                        <div class="feature-info">
                            @if ($shortcode->feature_1_icon || $shortcode->feature_1_title || $shortcode->feature_1_description)
                                <div class="feature-info-box">
                                    <div class="feature-title">
                                        @if ($shortcode->feature_1_icon)
                                            {!! RvMedia::image($shortcode->feature_1_icon, $shortcode->feature_1_title ?: __('Feature icon')) !!}
                                        @endif
                                        @if ($shortcode->feature_1_title)
                                            <h6>{!! BaseHelper::clean(nl2br($shortcode->feature_1_title)) !!}</h6>
                                        @endif
                                    </div>
                                    @if ($shortcode->feature_1_description)
                                        <div class="infotext">{{ $shortcode->feature_1_description }}</div>
                                    @endif
                                </div>
                            @endif

                            @if ($shortcode->feature_2_icon || $shortcode->feature_2_title || $shortcode->feature_2_description)
                                <div class="feature-info-box">
                                    <div class="feature-title">
                                        @if ($shortcode->feature_2_icon)
                                            {!! RvMedia::image($shortcode->feature_2_icon, $shortcode->feature_2_title ?: __('Feature icon')) !!}
                                        @endif
                                        @if ($shortcode->feature_2_title)
                                            <h6>{!! BaseHelper::clean(nl2br($shortcode->feature_2_title)) !!}</h6>
                                        @endif
                                    </div>
                                    @if ($shortcode->feature_2_description)
                                        <div class="infotext">{{ $shortcode->feature_2_description }}</div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif

                    @if ($shortcode->booking_title || $shortcode->booking_phone || $shortcode->button_label)
                        <div class="booking-info">
                            @if ($shortcode->booking_title || $shortcode->booking_phone)
                                <div class="bk-title">
                                    @if ($shortcode->booking_title)
                                        {!! BaseHelper::clean(nl2br($shortcode->booking_title)) !!}
                                    @endif
                                    @if ($phone = theme_option('booking_phone'))
                                        <a class="bk-no" href="tel:{{ $phone }}">{{ $phone }}</a>
                                    @endif
                                </div>
                            @endif

                            @if ($shortcode->button_label && $shortcode->button_url)
                                <div class="link-box">
                                    <a href="{{ $shortcode->button_url }}" class="theme-btn btn-style-two clearfix">
                                        <span class="btn-wrap">
                                            <span class="text-one">{{ $shortcode->button_label }}</span>
                                            <span class="text-two">{{ $shortcode->button_label }}</span>
                                        </span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!--Col-->
            <div class="image-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                <div class="inner wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="0ms">
                    @if ($shortcode->image_1)
                        <div class="images parallax-scene-1">
                            <div class="image" data-depth="0.15">
                                {!! RvMedia::image($shortcode->image_1, __('About image')) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>

@if ($shortcode->show_intro_video == 'yes' && ($shortcode->intro_video_url || $shortcode->intro_background_image))
    <!--Intro Section-->
    <section class="intro-section">
        @if ($shortcode->intro_animation_image)
            <div class="intro-anim-image">
                {!! RvMedia::image($shortcode->intro_animation_image, __('Animation image')) !!}
            </div>
        @endif
        
        @if ($shortcode->intro_background_image)
            <div class="image-layer" style="background-image: url({{ RvMedia::getImageUrl($shortcode->intro_background_image) }});"></div>
        @endif
        
        <div class="auto-container">
            <div class="content-box">
                @if ($shortcode->intro_video_url)
                    <div class="play-btn">
                        <a href="{{ $shortcode->intro_video_url }}" class="lightbox-image theme-btn">
                            <span class="icon fa-sharp-duotone fa-solid fa-play"><i class="ripple"></i></span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
