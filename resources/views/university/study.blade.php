<x-university.layout title="Study" description="Search and filter the SmartU programme guide.">
    <x-university.heading title="Find a programme" label="Study" intro="Compare subjects and levels to find a programme that suits your interests." photo="classroom" />

    <section class="site-container section-space">
        <form action="{{ route('university.study') }}" method="GET" class="study-search" aria-label="Filter programmes">
            <div class="form-field">
                <label for="programme-search">Search by subject</label>
                <input id="programme-search" type="search" name="q" placeholder="e.g. Business" maxlength="100" value="{{ $search }}">
            </div>
            <div class="form-field">
                <label for="programme-level">Level of study</label>
                <select id="programme-level" name="level">
                    <option value="">All levels</option>
                    @foreach ($levels as $value => $label)
                        <option value="{{ $value }}" @selected($level === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button class="button button--primary inline-flex items-center gap-2" type="submit"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>Search</button>
        </form>

        <div class="section-heading results-heading">
            <h2>{{ trans_choice('{0} No programmes found|{1} :count programme found|[2,*] :count programmes found', count($programmes)) }}</h2>
            @if ($search !== '' || $level !== '')
                <a class="text-link" href="{{ route('university.study') }}">Clear filters</a>
            @endif
        </div>
        <p class="fine-print catalogue-note">This guide contains sample programmes. Check availability and requirements with the university before applying.</p>
        @if ($programmes)
            <div class="programme-grid">
                @foreach ($programmes as $slug => $programme)
                    <x-university.programme-card :slug="$slug" :programme="$programme" />
                @endforeach
            </div>
        @else
            <p>Try a different search term or choose another level of study.</p>
        @endif
    </section>
</x-university.layout>
