<!--Services Section-->
<section class="services-section section-kt">
    <div class="auto-container">
        <div class="title-box centered">
            @if ($shortcode->subtitle)
                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
            @endif
            @if ($shortcode->title)
                <h2>{!! BaseHelper::clean(nl2br($shortcode->title)) !!}</h2>
            @endif
        </div>
        <div class="row clearfix">
            <div class="s-col col-lg-4 col-md-6 col-sm-12">
                <div class="inner wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="0ms">
                    @if ($shortcode->service_1_icon || $shortcode->service_1_title || $shortcode->service_1_description)
                        <div class="s-block alternate">
                            <div class="inner">
                                @if ($shortcode->service_1_icon)
                                    <div class="icon-box">
                                        {!! RvMedia::image($shortcode->service_1_icon, $shortcode->service_1_title ?: __('Service icon')) !!}
                                    </div>
                                @endif
                                @if ($shortcode->service_1_title)
                                    <h6>{!! BaseHelper::clean(nl2br($shortcode->service_1_title)) !!}</h6>
                                @endif
                                @if ($shortcode->service_1_description)
                                    <div class="text">{{ $shortcode->service_1_description }}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    @if ($shortcode->service_2_icon || $shortcode->service_2_title || $shortcode->service_2_description)
                        <div class="s-block alternate">
                            <div class="inner">
                                @if ($shortcode->service_2_icon)
                                    <div class="icon-box">
                                        {!! RvMedia::image($shortcode->service_2_icon, $shortcode->service_2_title ?: __('Service icon')) !!}
                                    </div>
                                @endif
                                @if ($shortcode->service_2_title)
                                    <h6>{!! BaseHelper::clean(nl2br($shortcode->service_2_title)) !!}</h6>
                                @endif
                                @if ($shortcode->service_2_description)
                                    <div class="text">{{ $shortcode->service_2_description }}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="s-col last col-lg-4 col-md-6 col-sm-12">
                <div class="inner wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="0ms">
                    @if ($shortcode->service_3_icon || $shortcode->service_3_title || $shortcode->service_3_description)
                        <div class="s-block">
                            <div class="inner">
                                @if ($shortcode->service_3_icon)
                                    <div class="icon-box">
                                        {!! RvMedia::image($shortcode->service_3_icon, $shortcode->service_3_title ?: __('Service icon')) !!}
                                    </div>
                                @endif
                                @if ($shortcode->service_3_title)
                                    <h6>{!! BaseHelper::clean(nl2br($shortcode->service_3_title)) !!}</h6>
                                @endif
                                @if ($shortcode->service_3_description)
                                    <div class="text">{{ $shortcode->service_3_description }}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    @if ($shortcode->service_4_icon || $shortcode->service_4_title || $shortcode->service_4_description)
                        <div class="s-block">
                            <div class="inner">
                                @if ($shortcode->service_4_icon)
                                    <div class="icon-box">
                                        {!! RvMedia::image($shortcode->service_4_icon, $shortcode->service_4_title ?: __('Service icon')) !!}
                                    </div>
                                @endif
                                @if ($shortcode->service_4_title)
                                    <h6>{!! BaseHelper::clean(nl2br($shortcode->service_4_title)) !!}</h6>
                                @endif
                                @if ($shortcode->service_4_description)
                                    <div class="text">{{ $shortcode->service_4_description }}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            @if ($shortcode->center_image)
                <div class="image-col col-lg-4 col-md-12 col-sm-12">
                    <div class="inner wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="image-box">
                            {!! RvMedia::image($shortcode->center_image, __('Services image')) !!}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>