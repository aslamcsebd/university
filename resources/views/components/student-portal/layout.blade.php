@props(['title'])

<x-app-layout :student-portal="true">
    <x-slot name="title">{{ $title }}</x-slot>

    <div class="mx-auto max-w-6xl space-y-6">
        <h1>{{ $title }}</h1>
        {{ $slot }}
    </div>
</x-app-layout>
