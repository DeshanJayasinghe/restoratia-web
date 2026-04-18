@extends(Theme::getThemeNamespace('layouts.base'))

@section('content')
    {!! Theme::partial('header') !!}

    {!! Theme::get('beforeContent') !!}

    <div class="full-width-content">
        {!! Theme::content() !!}
    </div>

    {!! Theme::get('afterContent') !!}

    {!! Theme::partial('footer') !!}

    {!! Theme::partial('hidden-bar') !!}

    {!! Theme::partial('scroll-to-top') !!}
@endsection
