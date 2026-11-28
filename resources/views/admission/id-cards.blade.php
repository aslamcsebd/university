<x-app-layout>
    <x-slot name="title">Student ID Cards</x-slot>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Student ID Cards</h1>
    @access('admissions.id-cards')
        @include('students.card-list', ['cardsRoute' => 'admissions.id-cards', 'canPrint' => true, 'cardFilters' => []])
    @endaccess
</x-app-layout>
