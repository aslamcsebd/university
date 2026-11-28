@props(['slug', 'programme'])

<article class="content-card programme-card">
    <p class="card-category">{{ ucfirst($programme['level']) }} · {{ $programme['school'] }}</p>
    <h3><a href="{{ route('university.programme', $slug) }}">{{ $programme['name'] }}</a></h3>
    <p>{{ $programme['summary'] }}</p>
    <a href="{{ route('university.programme', $slug) }}" class="text-link" aria-label="Explore {{ $programme['name'] }}">Explore programme <span aria-hidden="true">↗</span></a>
</article>
