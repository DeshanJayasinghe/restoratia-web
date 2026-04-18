<div class="col-lg-4 col-md-4 col-sm-12">
    @if ($config['show_copyright'])
        <p>{!! Theme::getSiteCopyright() !!}</p>
    @endif
</div>

<div class="col-lg-4 col-md-4 col-sm-12">
    @if ($config['show_social_links'] && ($socials = Theme::getSocialLinks()))
        <ul class="social_media">
            @foreach ($socials as $social)
                @continue(! $social->getUrl() || ! $social->getIconHtml())
                <li>
                    <a {!! $social->getAttributes(['target' => '_blank']) !!}>
                        {!! $social->getIconHtml() !!}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>

<div class="col-lg-4 col-md-4 col-sm-12">
    @if ($config['show_developer_text'])
        <p class="developer_text">{!! BaseHelper::clean($config['developer_text']) !!}</p>
    @endif
</div>
