@php
    $breadcrumbEnabled = Theme::breadcrumb()->enabled();

    if ($breadcrumbEnabled) {
        $breadcrumbEnabled = match (Theme::get('breadcrumbEnabled')) {
            '1' => true,
            '0' => false,
            default => Theme::breadcrumb()->enabled(),
        };
    }
@endphp

@if ($breadcrumbEnabled)
    <section class="inner-banner">
        @php
            $pageSpecificImage = Theme::get('breadcrumbBackgroundImage');
            $backgroundImage = $pageSpecificImage ?: theme_option('breadcrumb_background_image');
            $defaultBackground = Theme::asset()->url('images/background/banner-image-5.jpg');
        @endphp
        <div
            class="image-layer"
            style="background-image: url({{ $backgroundImage ? RvMedia::getImageUrl($backgroundImage) : $defaultBackground }});"
        ></div>
        <div class="auto-container">
            <div class="inner">
                <h1>{{ SeoHelper::getTitleOnly() }}</h1>
                @if (count($crumbs = Theme::breadcrumb()->getCrumbs()) > 1)
                    <nav
                        aria-label="breadcrumb"
                        class="breadcrumb-nav"
                    >
                        <ol class="breadcrumb">
                            @foreach ($crumbs as $crumb)
                                @if ($loop->last)
                                    <li
                                        class="breadcrumb-item active"
                                        aria-current="page"
                                    >{{ $crumb['label'] }}</li>
                                @else
                                    <li class="breadcrumb-item">
                                        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ol>
                    </nav>
                @endif
            </div>
        </div>
    </section>
    <!--End Banner Section -->
@endif

<style>
    .inner-banner .breadcrumb-nav {
        margin-top: 20px;
    }

    .inner-banner .breadcrumb {
        background: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-wrap: wrap;
        list-style: none;
        justify-content: center;
    }

    .inner-banner .breadcrumb-item {
        color: #fff;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .inner-banner .breadcrumb-item+.breadcrumb-item::before {
        content: "/";
        padding: 0 10px;
        color: rgba(255, 255, 255, 0.5);
    }

    .inner-banner .breadcrumb-item a {
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .inner-banner .breadcrumb-item a:hover {
        color: var(--theme-color);
    }

    .inner-banner .breadcrumb-item.active {
        color: var(--theme-color);
    }
</style>
