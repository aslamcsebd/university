<x-university.layout description="Explore programmes, admissions, campus life and research at Smart University.">
    @php
        $slides = [
            ['photo' => 'campus', 'label' => 'Welcome to Smart University', 'title' => 'A world of possibility.', 'description' => 'Explore what you can study, how to join us, and what life at SmartU could look like.', 'route' => 'study', 'action' => 'Explore Programmes'],
            ['photo' => 'classroom', 'label' => 'Study at SmartU', 'title' => 'Learn with purpose.', 'description' => 'Find the subjects that interest you and explore what you could learn next.', 'route' => 'study', 'action' => 'Find a programme'],
            ['photo' => 'community', 'label' => 'Campus life', 'title' => 'Find your people.', 'description' => 'Discover campus spaces, student activities, and ways to meet people outside the classroom.', 'route' => 'campus', 'action' => 'Explore campus life'],
        ];
    @endphp

    <section class="university-hero" aria-label="Discover Smart University" aria-roledescription="carousel" data-carousel>
        @foreach ($slides as $slide)
            <div class="hero-slide" data-slide role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" @if (! $loop->first) hidden @endif>
                @if ($loop->first)
                    <x-university.photo :name="$slide['photo']" sizes="100vw" priority class="hero-image" />
                @else
                    <template data-slide-image>
                        <x-university.photo :name="$slide['photo']" sizes="100vw" class="hero-image" />
                    </template>
                @endif
                <div class="site-container hero-content">
                    <div class="hero-copy">
                        <p class="eyebrow">{{ $slide['label'] }}</p>
                        @if ($loop->first)
                            <h1>{{ $slide['title'] }}</h1>
                        @else
                            <h2>{{ $slide['title'] }}</h2>
                        @endif
                        <p class="hero-summary">{{ $slide['description'] }}</p>
                        <div class="button-row">
                            <a href="{{ route('university.'.$slide['route']) }}" class="button button--gold">{{ $slide['action'] }} <span aria-hidden="true">↗</span></a>
                            <a href="{{ route('university.admissions') }}" class="button button--outline-light">Admissions</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="site-container carousel-panel" data-carousel-controls hidden>
            <div class="carousel-controls">
                <button type="button" data-slide-prev aria-label="Previous slide">←</button>
                <div class="slide-dots">
                    @foreach ($slides as $slide)
                        <button type="button" data-slide-target="{{ $loop->index }}" aria-label="{{ $slide['label'] }}" @if ($loop->first) aria-current="true" @endif></button>
                    @endforeach
                </div>
                <button type="button" data-slide-next aria-label="Next slide">→</button>
                <span class="sr-only" aria-live="polite" data-slide-status></span>
            </div>
        </div>
    </section>

    <nav class="quick-links" aria-label="Popular pages">
        <div class="site-container quick-grid">
            <a href="{{ route('university.study') }}"><span><strong>Find a programme</strong><small>Browse undergraduate and postgraduate subjects</small></span><span class="quick-arrow" aria-hidden="true">↗</span></a>
            <a href="{{ route('university.admissions') }}"><span><strong>Plan your application</strong><small>Find out what to prepare and who to contact</small></span><span class="quick-arrow" aria-hidden="true">↗</span></a>
            <a href="{{ route('university.campus') }}"><span><strong>Explore campus life</strong><small>Discover student activities and support</small></span><span class="quick-arrow" aria-hidden="true">↗</span></a>
        </div>
    </nav>

    <section class="section-space site-container">
        <div class="section-heading">
            <div><p class="eyebrow">Study at SmartU</p><h2>Find your field.</h2></div>
            <a href="{{ route('university.study') }}" class="text-link">View all programmes <span aria-hidden="true">→</span></a>
        </div>
        <div class="programme-grid">
            @foreach (array_slice(config('university-website.programmes'), 0, 3, true) as $slug => $programme)
                <x-university.programme-card :slug="$slug" :programme="$programme" />
            @endforeach
        </div>
    </section>

    <section class="section-space section-tint">
        <div class="site-container split-content">
            <x-university.photo name="classroom" alt="Students collaborating around a table in a library" class="split-photo" />
            <div class="section-copy">
                <p class="eyebrow">Student life</p>
                <h2>Make the most of your time here.</h2>
                <p>Find places to study with classmates, make connections through student activities, and learn where to turn when you need support.</p>
                <a href="{{ route('university.campus') }}" class="text-link">Discover campus life <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="section-space site-container destinations-grid">
        <article>
            <p class="eyebrow">Research</p>
            <h2>Follow the question.</h2>
            <p>Explore the kinds of questions that bring students and researchers together.</p>
            <a class="text-link" href="{{ route('university.research') }}">Explore research <span aria-hidden="true">→</span></a>
        </article>
        <article>
            <p class="eyebrow">University news</p>
            <h2>From across SmartU.</h2>
            <p>Read announcements and updates published by the university.</p>
            <a class="text-link" href="{{ route('university.news') }}">Read university news <span aria-hidden="true">→</span></a>
        </article>
    </section>
</x-university.layout>
