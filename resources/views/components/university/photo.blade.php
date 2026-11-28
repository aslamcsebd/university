@props(['name', 'alt' => '', 'sizes' => '(max-width: 760px) 100vw, 50vw', 'priority' => false])

<img {{ $attributes }}
     src="{{ asset('images/university/'.$name.'-720.webp') }}"
     srcset="{{ asset('images/university/'.$name.'-720.webp') }} 720w, {{ asset('images/university/'.$name.'-1440.webp') }} 1440w"
     sizes="{{ $sizes }}"
     width="1440" height="900" alt="{{ $alt }}"
     @if ($priority) fetchpriority="high" @else loading="lazy" decoding="async" @endif>
