<x-university.layout title="University News" description="Read the announcements and stories published by Smart University.">
    <x-university.heading title="University news" label="News" intro="Announcements and updates from across Smart University." />

    <section class="site-container section-space">
        <div class="section-heading"><h2>Latest news</h2></div>
        <div class="programme-grid">
            @forelse ($stories as $story)
                <article class="content-card">
                    <time class="card-category" datetime="{{ $story->published_at->toDateString() }}">{{ $story->published_at->format('j F Y') }}</time>
                    <h3><a href="{{ route('university.story', $story->slug) }}">{{ $story->title }}</a></h3>
                    <p>{{ str($story->body)->stripTags()->squish()->limit(150) }}</p>
                    <a class="text-link" href="{{ route('university.story', $story->slug) }}" aria-label="Read {{ $story->title }}">Read story →</a>
                </article>
            @empty
                <p>There are no university announcements on this page.</p>
            @endforelse
        </div>
        @if ($stories->hasPages())
            <nav class="news-pagination" aria-label="News pages">
                @if ($stories->previousPageUrl())
                    <a class="button button--outline" href="{{ $stories->previousPageUrl() }}">← Previous</a>
                @endif
                @if ($stories->nextPageUrl())
                    <a class="button button--outline" href="{{ $stories->nextPageUrl() }}">Next →</a>
                @endif
            </nav>
        @endif
    </section>
</x-university.layout>
