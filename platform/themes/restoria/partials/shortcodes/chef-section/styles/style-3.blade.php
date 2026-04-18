<!--Fluid Section Style 3 - Chef Bio Style 2-->
<section class="fluid-section chef-bio alternate">
    <div class="outer-container">
        <div class="row clearfix">
            <!--Col-->
            <div class="content-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                <div
                    class="inner clearfix wow fadeInLeft"
                    data-wow-duration="1500ms"
                    data-wow-delay="0ms"
                >
                    <div class="content-box">
                        @if ($shortcode->chef_image)
                            <div class="chef-thumb">
                                {!! RvMedia::image($shortcode->chef_image, $shortcode->chef_name ?: __('Chef')) !!}
                            </div>
                        @endif

                        <div class="title-box centered">
                            @if ($shortcode->subtitle)
                                <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                            @endif
                            @if ($shortcode->chef_name)
                                <h2>{{ $shortcode->chef_name }}</h2>
                            @endif
                            @if ($shortcode->description)
                                <div class="text">{{ $shortcode->description }}</div>
                            @endif
                        </div>
                        @if ($shortcode->button_label && $shortcode->button_url)
                            <div class="link-box">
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
            <div class="image-col col-xl-6 col-lg-6 col-md-12 col-sm-12">
                <div
                    class="inner wow fadeInRight"
                    data-wow-duration="1500ms"
                    data-wow-delay="0ms"
                >
                    @if ($shortcode->background_image)
                        <div
                            class="image-layer"
                            style="background-image: url({{ RvMedia::getImageUrl($shortcode->background_image) }});"
                        ></div>
                    @endif
                    <div class="image">
                        @if ($shortcode->background_image)
                            {!! RvMedia::image($shortcode->background_image, __('Chef')) !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>