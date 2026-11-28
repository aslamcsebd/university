<x-university.layout :title="$story->title">
    <x-university.heading :title="$story->title" :label="$story->published_at->format('j F Y')" :back="route('university.news')" back-label="All university news" />

    <article class="site-container section-space prose">
        <div class="story-body">{{ $story->body }}</div>
    </article>
</x-university.layout>
