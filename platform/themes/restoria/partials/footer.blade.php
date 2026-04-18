<footer class="main-footer" role="contentinfo" aria-label="{{ __('Site footer') }}">
    @if ($mainFooter = dynamic_sidebar('footer_sidebar'))
        <div class="upper-section section-kt">
            <div class="auto-container">
                <div class="row clearfix">
                    {!! $mainFooter !!}
                </div>
            </div>
        </div>
    @endif

    @if ($bottomFooter = dynamic_sidebar('footer_bottom_sidebar'))
        <div class="bottom_footer">
            <div class="auto-container">
                <div class="row clearfix">
                    {!! $bottomFooter !!}
                </div>
            </div>
        </div>
    @endif
</footer>
