@props(['title', 'records', 'storeRoute', 'icon' => null])

<section {{ $attributes->class(['dashboard-panel' => $icon, 'rounded-xl border border-gray-200 bg-white p-5' => ! $icon]) }}>
    @if($icon)
        <header class="dashboard-panel-header">
            <h2 class="flex items-center gap-3">
                <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[var(--admin-inset)] text-[var(--admin-muted)]" aria-hidden="true">
                    <x-sidebar-icon :name="$icon" />
                </span>
                {{ $title }}
            </h2>
        </header>
    @else
        <h2 class="mb-3 font-semibold text-gray-900">{{ $title }}</h2>
    @endif
    <div @class(['px-5 pb-4 pt-2' => $icon])>
        <ul @class([
            'mb-3 divide-y text-sm text-gray-700',
            'divide-[var(--admin-border)]' => $icon,
            'divide-gray-100' => ! $icon,
        ])>
            @forelse($records as $record)
                <li class="flex items-center justify-between gap-2 py-2"><span class="min-w-0 break-words">{{ $record->name }}</span><x-record-status-switch :record="$record" /></li>
            @empty
                <li class="py-2 text-gray-500">No records yet.</li>
            @endforelse
        </ul>
        @if($records instanceof \Illuminate\Contracts\Pagination\Paginator && $records->hasPages())
            <div class="mb-3">{{ $records->links() }}</div>
        @endif
        @access($storeRoute)
            <form method="POST" action="{{ route($storeRoute) }}" class="flex items-end gap-2">
                @csrf
                <label class="min-w-0 flex-1 text-sm text-gray-700">Name
                    <input name="name" type="text" maxlength="100" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                </label>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Add</button>
            </form>
        @endaccess
    </div>
</section>
