@php
    SeoHelper::setTitle(__('404 - Page Not Found'));
    Theme::fireEventGlobalAssets();
    Theme::set('breadcrumbEnabled', '0');
@endphp

@extends(Theme::getThemeNamespace('layouts.base'))

@section('content')
    <section class="error-404-section section-kt">
        <div class="auto-container">
            <div class="error-content">
                <div class="error-icon" data-aos="fade-up" data-aos-duration="1000">
                    <span class="error-number">
                        <span>4</span>
                        <span class="plate-icon">
                            <i class="fas fa-compact-disc"></i>
                        </span>
                        <span>4</span>
                    </span>
                </div>

                <h2 data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    {{ __('Oops! This Page is Not on the Menu') }}
                </h2>

                <p data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                    {{ __('It seems the page you\'re looking for has been moved from our kitchen or never existed.') }}<br>
                    {{ __('Don\'t worry, we have plenty of other delicious pages for you to explore!') }}
                </p>

                <div class="button-box" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                    <a href="{{ BaseHelper::getHomepageUrl() }}" class="theme-btn btn-style-one">
                        <span class="btn-title">{{ __('Back to Home') }}</span>
                    </a>
                </div>

                @if($image = theme_option('404_image'))
                    <div class="error-image" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                        {{ RvMedia::image($image, __('404 Error'), 'error-404') }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <style>
        .error-404-section {
            padding: 120px 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .show-admin-bar .error-404-section {
            min-height: calc(100vh - 40px);
        }

        .error-content {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        .error-icon {
            margin-bottom: 40px;
        }

        .error-number {
            display: inline-flex;
            align-items: center;
            gap: 20px;
            font-size: 180px;
            font-weight: 700;
            line-height: 1;
        }

        .error-number span {
            display: inline-block;
            animation: float 3s ease-in-out infinite;
        }

        .error-number span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .error-number span:nth-child(3) {
            animation-delay: 0.4s;
        }

        .plate-icon {
            font-size: 140px;
            color: var(--theme-color);
            position: relative;
            top: -10px;
        }

        .plate-icon i {
            animation: rotate 4s linear infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
        .error-image {
            margin-top: 60px;
        }

        .error-image img {
            max-width: 400px;
            width: 100%;
            height: auto;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .error-number {
                font-size: 100px;
            }

            .plate-icon {
                font-size: 80px;
            }

            .error-content h2 {
                font-size: 28px;
            }

            .error-content p {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .error-404-section {
                padding: 80px 0;
            }

            .error-number {
                font-size: 80px;
            }

            .plate-icon {
                font-size: 60px;
            }

            .error-content h2 {
                font-size: 24px;
            }
        }
    </style>
@endsection
