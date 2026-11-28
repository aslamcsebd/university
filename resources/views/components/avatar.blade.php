@props(['name', 'photo' => null, 'loading' => 'lazy'])

@if($photo)
    <img src="{{ asset('storage/'.$photo) }}" loading="{{ $loading }}" decoding="async" alt="" {{ $attributes->class('rounded-full object-cover') }}>
@else
    <span aria-hidden="true" {{ $attributes->class('inline-flex shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-medium text-white') }}>
        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($name, 0, 2)) }}
    </span>
@endif
