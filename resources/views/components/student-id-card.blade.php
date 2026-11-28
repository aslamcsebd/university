@props(['student', 'university', 'universityName', 'printing' => false])

@php
    $initials = Str::upper(mb_substr((string) $student->first_name, 0, 1).mb_substr((string) $student->last_name, 0, 1));
@endphp

<article class="student-id-card" aria-label="Student ID card for {{ $student->full_name }}">
    <header class="student-id-card__header">
        <span class="student-id-card__mark" aria-hidden="true">
            <x-sidebar-icon name="academic-cap" />
            @if($university?->logo)
                <img src="{{ $university->logo_url }}" alt="" onerror="this.hidden = true">
            @endif
        </span>
        <div class="student-id-card__brand">
            <p>{{ $universityName }}</p>
            <span>Student ID Card</span>
        </div>
    </header>

    <div class="student-id-card__body">
        <div class="student-id-card__photo" aria-hidden="true">
            {{ $initials !== '' ? $initials : 'ID' }}
            @if($student->photo)
                <img src="{{ $student->photo_url }}" alt="" width="64" height="76" loading="{{ $printing ? 'eager' : 'lazy' }}" onerror="this.hidden = true">
            @endif
        </div>
        <div class="student-id-card__details">
            <h2 class="student-id-card__name">{{ $student->full_name }}</h2>
            @if($student->program)
                <p class="student-id-card__program">{{ $student->program->name }}</p>
            @endif
            @if($student->batch)
                <p class="student-id-card__batch">Batch {{ $student->batch->name }}</p>
            @endif
        </div>
    </div>

    <footer class="student-id-card__footer">
        <span>Student ID</span>
        <strong>{{ $student->student_id }}</strong>
    </footer>
</article>
