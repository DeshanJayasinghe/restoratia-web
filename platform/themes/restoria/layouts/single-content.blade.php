@extends(Theme::getThemeNamespace('layouts.base'))

@section('content')
    {!! Theme::partial('header') !!}


    <section class="pb-5 pt-5">
        <div class="auto-container">
            {!! Theme::content() !!}
        </div>
    </section>

    {!! Theme::partial('footer') !!}

    {!! Theme::partial('hidden-bar') !!}

    {!! Theme::partial('scroll-to-top') !!}
@endsection
