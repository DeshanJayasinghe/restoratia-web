<!--Why Choose Us Section-->
<section class="why-us-two section-kt">
    <div class="auto-container">
        <div class="title-box centered">
            @if ($shortcode->subtitle)
                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
            @endif
            @if ($shortcode->title)
                <h2>{{ $shortcode->title }}</h2>
            @endif
        </div>
        
        <div class="row clearfix">
            @for ($i = 1; $i <= 4; $i++)
                @if ($shortcode->{'feature_image_' . $i} && $shortcode->{'feature_title_' . $i})
                    <!--Block-->
                    <div class="why-block-two col-xl-3 col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="inner-box wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="{{ ($i - 1) * 300 }}ms">
                            <div class="image-box">
                                {!! RvMedia::image($shortcode->{'feature_image_' . $i}, $shortcode->{'feature_title_' . $i}) !!}
                            </div>
                            <div class="over-box">
                                <h6>{{ $shortcode->{'feature_title_' . $i} }}</h6>
                            </div>
                        </div>
                    </div>
                @endif
            @endfor
        </div>

        @if ($shortcode->show_statistics === 'yes')
            <div class="fact-counter">
                <div class="row clearfix">
                    @for ($i = 1; $i <= 4; $i++)
                        @if ($shortcode->{'stat_number_' . $i} && $shortcode->{'stat_title_' . $i})
                            <div class="fact-block col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="inner clearfix">
                                    <div class="fact-count">
                                        <div class="count-box">
                                            <span class="count-text" data-stop="{{ $shortcode->{'stat_number_' . $i} }}" data-speed="{{ 2000 - ($i - 1) * 300 }}">0</span>
                                            @if ($shortcode->{'stat_suffix_' . $i})
                                                <i>{{ $shortcode->{'stat_suffix_' . $i} }}</i>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="fact-title">{{ $shortcode->{'stat_title_' . $i} }}</div>
                                    @if ($shortcode->{'stat_description_' . $i})
                                        <p>{{ $shortcode->{'stat_description_' . $i} }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endfor
                </div>
            </div>
        @endif
    </div>
</section>