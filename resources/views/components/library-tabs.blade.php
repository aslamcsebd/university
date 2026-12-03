@props(['active' => null])

@php
    $tabs = [
        ['label' => 'Books', 'route' => 'library.index', 'key' => 'books'],
        ['label' => 'Members', 'route' => 'library.members', 'key' => 'members'],
        ['label' => 'Issue / Return', 'route' => 'library.issue', 'key' => 'issue'],
        ['label' => 'Overdue', 'route' => 'library.overdue', 'key' => 'overdue'],
    ];
@endphp

<nav class="mb-4 flex gap-1 border-b border-gray-200">
    @foreach ($tabs as $tab)
        @access($tab['route'])
            <a href="{{ route($tab['route']) }}"
               class="-mb-px border-b-2 px-4 py-2 text-sm font-medium {{ $active === $tab['key'] ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">{{ $tab['label'] }}</a>
        @endaccess
    @endforeach
</nav>