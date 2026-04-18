@php
    $socialLinks = Theme::getSocialLinks();
@endphp

@if ($socialLinks && count($socialLinks) > 0)
    <div class="banner-social-list">
        <span class="line"></span>

        <ul class="custom-ul">
            @foreach ($socialLinks as $social)
                @if (!empty($social->getUrl()) && !empty($social->getName()))
                    <li>
                        <a
                            href="{{ $social->getUrl() }}"
                            target="_blank"
                            title="{{ $social->getName() }}"
                        >
                            {{ strtoupper(substr($social->getName(), 0, 2)) }}
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>

        <span class="line"></span>
    </div>
@endif
