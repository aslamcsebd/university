@props(['icon', 'label', 'href' => null, 'showLabel' => false, 'danger' => false, 'as' => null])

@php
    $tag = $as ?? ($href === null ? 'button' : 'a');
    $defaults = ['title' => $label];
    if ($tag === 'button') {
        $defaults['type'] = 'button';
    }
@endphp

<{{ $tag }}
    @if ($href !== null) href="{{ $href }}" @endif
    {{ $attributes->class(['row-action', 'row-action--danger' => $danger || in_array($icon, ['delete', 'reject'], true)])->merge($defaults) }}>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        @switch($icon)
            @case('view')
                <path d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7C20.268 16.057 16.477 19 12 19S3.732 16.057 2.458 12Z"/>
                <circle cx="12" cy="12" r="3"/>
                @break
            @case('edit')
                <path d="M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5m-1.414-9.414a2 2 0 0 1 2.828 2.828L11.828 15H9v-2.828l8.586-8.586Z"/>
                @break
            @case('delete')
                <path d="M4 7h16m-14 0 1 13h10l1-13M9 7V4h6v3m-5 3v6m4-6v6"/>
                @break
            @case('approve')
                <path d="m5 12 4 4 10-10"/>
                @break
            @case('reject')
                <path d="m6 6 12 12M18 6 6 18"/>
                @break
            @case('publish')
                <path d="M12 16V4m-4 4 4-4 4 4M5 15v5h14v-5"/>
                @break
            @case('download')
                <path d="M12 4v12m-4-4 4 4 4-4M5 16v4h14v-4"/>
                @break
            @case('print')
                <path d="M7 8V4h10v4M7 17H4V8h16v9h-3m-10-3h10v6H7Zm10-3h.01"/>
                @break
            @case('return')
                <path d="m8 5-4 4 4 4M4 9h11a5 5 0 0 1 0 10h-2"/>
                @break
            @case('end')
                <path d="M10 5H5v14h5m4-11 4 4-4 4m4-4H9"/>
                @break
            @case('payment')
                <path d="M3 7h18v10H3Zm0 3h18M7 14h3"/>
                @break
            @case('add')
                <path d="M12 5v14M5 12h14"/>
                @break
        @endswitch
    </svg>
    <span @class(['sr-only' => ! $showLabel])>{{ $label }}</span>
</{{ $tag }}>
