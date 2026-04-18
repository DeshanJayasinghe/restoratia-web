<ul {!! $options !!}>
    @foreach ($menu_nodes as $key => $row)
        <li @class([
            'dropdown' => $row->has_child,
            $row->css_class,
            'current' => $row->active,
        ])>
            <a
                href="{{ $row->url }}"
                target="{{ $row->target }}"
            >
                {!! $row->icon_html !!}
                {{ $row->title }}
            </a>
            @if ($row->has_child)
                <ul>
                    @foreach ($row->child as $child)
                        <li @class([$child->css_class, 'current' => $child->active])>
                            <a
                                href="{{ $child->url }}"
                                target="{{ $child->target }}"
                            >
                                {!! $child->icon_html !!}
                                {{ $child->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>
