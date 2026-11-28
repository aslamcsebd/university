<x-university.layout :title="$programme['name']" :description="$programme['summary']">
    <x-university.heading :title="$programme['name']" :label="ucfirst($programme['level']).' · '.$programme['school']" :intro="$programme['summary']" :back="route('university.study')" back-label="All programmes" />

    <div class="site-container section-space article-grid">
        <article class="prose">
            <h2>What you could study</h2>
            <ul>
                @foreach ($programme['topics'] as $topic)
                    <li>{{ $topic }}</li>
                @endforeach
            </ul>
        </article>
        <aside class="content-card next-steps">
            <h2>Thinking about applying?</h2>
            <p>This is a sample programme. Check availability and entry requirements with the university before applying.</p>
            <a class="text-link" href="{{ route('university.admissions') }}">Visit admissions <span aria-hidden="true">→</span></a>
        </aside>
    </div>
</x-university.layout>
