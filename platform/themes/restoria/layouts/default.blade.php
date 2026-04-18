@extends(Theme::getThemeNamespace('layouts.base'))

@section('content')
    {!! Theme::partial('header') !!}

    {!! Theme::content() !!}

    {!! Theme::partial('footer') !!}

    {!! Theme::partial('hidden-bar') !!}

    {!! Theme::partial('scroll-to-top') !!}
@endsection
