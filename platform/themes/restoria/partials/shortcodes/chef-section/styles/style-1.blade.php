<!--chef Section 1-->
<section class="chef-section-1 section-kt">
    <div class="auto-container">

        <div class="row clearfix">
            <!--Block-->
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                <div class="title-box">
                    @if ($shortcode->subtitle)
                        <div class="subtitle"><span>{{ $shortcode->subtitle }}</span></div>
                    @endif
                    @if ($shortcode->title)
                        <h2>{{ $shortcode->title }}</h2>
                    @endif
                    @if ($shortcode->description)
                        <p>{{ $shortcode->description }}</p>
                    @endif
                    @if ($shortcode->show_button !== 'no' && $shortcode->button_url && $shortcode->button_text)
                        <div class="link-box">
                            <a
                                href="{{ $shortcode->button_url }}"
                                class="theme-btn btn-style-two clearfix"
                            >
                                <span class="btn-wrap">
                                    <span class="text-one">{{ $shortcode->button_text }}</span>
                                    <span class="text-two">{{ $shortcode->button_text }}</span>
                                </span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!--Block-->
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 position-relative">
                <div class="chef-image image1 parallax-scene-1">
                    @if ($shortcode->chef_image_1)
                        <img
                            data-depth="0.15"
                            src="{{ RvMedia::getImageUrl($shortcode->chef_image_1) }}"
                            alt="{{ $shortcode->title }}"
                        >
                    @endif
                </div>
                <div class="round-stamp">
                    @if ($shortcode->chef_badge)
                        <img
                            data-depth="0.50"
                            class="stamp_icon"
                            src="{{ RvMedia::getImageUrl($shortcode->chef_badge) }}"
                            alt="{{ __('chef badge') }}"
                        >
                    @endif
                </div>
            </div>

            <!--Block-->
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                <div class="chef-image image2 parallax-scene-2">
                    @if ($shortcode->chef_image_2)
                        <img
                            data-depth="0.50"
                            src="{{ RvMedia::getImageUrl($shortcode->chef_image_2) }}"
                            alt="{{ $shortcode->title }}"
                        >
                    @endif
                </div>
                <div class="chef-image image3 parallax-scene-3">
                    @if ($shortcode->chef_image_3)
                        <img
                            data-depth="0.50"
                            src="{{ RvMedia::getImageUrl($shortcode->chef_image_3) }}"
                            alt="{{ $shortcode->title }}"
                        >
                    @endif
                </div>
            </div>

        </div>

    </div>
</section>