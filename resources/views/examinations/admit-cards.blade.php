<x-app-layout>
    <x-slot name="title">Exam Admit Cards</x-slot>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Exam Admit Cards</h1>
    @access('admit-cards.index')
        <form method="GET" action="{{ route('admit-cards.index') }}" class="mb-5 flex flex-wrap items-end gap-3 rounded-xl border border-gray-200 bg-white p-4">
            <x-searchable-select id="session_course_id" name="session_course_id" label="Course and section" :options="$sessionCourses->map(fn($o)=>['id'=>$o->id,'name'=>$o->course?->name.' · '.$o->section?->name])" :selected="$selectedCourse?->id" required />
            <x-search-button />
        </form>
        @if($selectedCourse)
            @if($schedules->isEmpty())
                <p class="mb-4 text-sm text-gray-600">Publish an exam schedule for this course before printing admit cards.</p>
            @endif
            @include('students.card-list', ['cardsRoute' => 'admit-cards.index', 'canPrint' => $schedules->isNotEmpty(), 'cardFilters' => ['session_course_id' => $selectedCourse->id]])
        @elseif($sessionCourses->isEmpty())
            <p class="text-sm text-gray-600">There are no course offerings in the current semester.</p>
        @endif
    @endaccess
</x-app-layout>
