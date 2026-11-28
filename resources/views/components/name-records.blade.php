@props(['title', 'records', 'storeRoute'])

<section class="rounded-xl border border-gray-200 bg-white p-5">
    <h2 class="mb-3 font-semibold text-gray-900">{{ $title }}</h2>
    <ul class="mb-3 divide-y divide-gray-100 text-sm text-gray-700">
        @forelse($records as $record)
            <li class="flex items-center justify-between gap-2 py-2"><span>{{ $record->name }}</span><x-record-status-switch :record="$record" /></li>
        @empty
            <li class="py-2 text-gray-500">No records yet.</li>
        @endforelse
    </ul>
    @access($storeRoute)
        <form method="POST" action="{{ route($storeRoute) }}" class="flex items-end gap-2">
            @csrf
            <label class="min-w-0 flex-1 text-sm text-gray-700">Name
                <input name="name" type="text" maxlength="100" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
            </label>
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Add</button>
        </form>
    @endaccess
</section>
