@props(['title', 'label' => null, 'intro' => null, 'photo' => null, 'back' => null, 'backLabel' => null])

<header @class(['page-heading', 'page-heading--photo' => $photo])>
    @if ($photo)
        <x-university.photo :name="$photo" sizes="100vw" priority class="page-heading-photo" />
    @endif
    <div class="site-container page-heading-content">
        @if ($back)
            <a class="back-link" href="{{ $back }}">← {{ $backLabel }}</a>
        @endif
        @if ($label)
            <p class="eyebrow">{{ $label }}</p>
        @endif
        <h1>{{ $title }}</h1>
        @if ($intro)
            <p class="page-intro">{{ $intro }}</p>
        @endif
    </div>
</header>
