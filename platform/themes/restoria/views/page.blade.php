@php
    Theme::set('breadcrumbEnabled', $page->getMetaData('breadcrumb_enabled', true));
    Theme::set('hideBreadcrumb', $page->getMetaData('hideBreadcrumb', false));

    $pageBreadcrumbImage = $page->getMetaData('breadcrumb_background', true);
    if ($pageBreadcrumbImage) {
        Theme::set('breadcrumbBackgroundImage', $pageBreadcrumbImage);
    }
@endphp

<section>
    {!! apply_filters(
        PAGE_FILTER_FRONT_PAGE_CONTENT,
        Html::tag('div', BaseHelper::clean($page->content), ['class' => 'ck-content'])->toHtml(),
        $page
    ) !!}
</section>
