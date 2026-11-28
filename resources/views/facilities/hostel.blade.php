<x-app-layout>
    <x-slot name="title">Hostel Management</x-slot>

    <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl">Hostel Management</h1>
            <p class="mt-1 text-sm text-[var(--admin-muted)]">Manage residences, rooms and room types.</p>
        </div>
        @access('hostel.allocations')
            <a href="{{ route('hostel.allocations') }}" class="inline-flex items-center gap-2 rounded-lg border border-[var(--admin-border)] bg-[var(--admin-surface)] px-4 py-2 text-sm font-semibold text-[var(--admin-accent-text)] hover:bg-[var(--admin-accent-bg)]">
                <x-sidebar-icon name="clipboard-list" aria-hidden="true" />
                Allocations
            </a>
        @endaccess
    </header>

    <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,2fr)_minmax(310px,1fr)]">
        <section class="min-w-0" aria-labelledby="hostel-list-heading">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 id="hostel-list-heading" class="text-base font-bold">Hostels</h2>
                <span class="text-xs font-medium tabular-nums text-[var(--admin-muted)]">{{ number_format($hostels->total()) }} total</span>
            </div>
            <div class="grid items-start gap-4 lg:grid-cols-2">
                @forelse($hostels as $hostel)
                    <article class="dashboard-panel" x-data="{ editing: @js(old('form_key') === $hostel->id) }">
                        <div class="flex items-start gap-3 px-4 py-4">
                            <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-[var(--admin-accent-bg)] text-[var(--admin-accent-text)]" aria-hidden="true">
                                <x-sidebar-icon name="office-building" />
                            </span>
                            <div class="min-w-0 flex-1 [overflow-wrap:anywhere]">
                                <h3 class="text-sm font-bold">{{ $hostel->name }}</h3>
                                <p class="mt-1 text-xs text-[var(--admin-muted)]">{{ $hostel->campus?->name ?? 'No campus' }}</p>
                            </div>
                            <span class="shrink-0 rounded-md bg-[var(--admin-inset)] px-2 py-1 text-xs font-medium text-[var(--admin-muted)]">{{ ucfirst($hostel->type) }}</span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-b-[inherit] border-t border-[var(--admin-border)] bg-[var(--admin-inset)] px-4 py-2.5">
                            <span class="whitespace-nowrap text-xs font-semibold tabular-nums text-[var(--admin-muted)]">
                                {{ number_format($hostel->rooms_count) }} {{ Str::plural('room', $hostel->rooms_count) }}
                            </span>
                            <div class="row-actions flex-wrap">
                                <x-record-status-switch :record="$hostel" />
                                @access('hostel.rooms')
                                    <x-row-action icon="view" label="Manage Rooms" show-label href="{{ route('hostel.rooms', $hostel) }}" />
                                @endaccess
                                @access('hostel.update')
                                    <x-row-action icon="edit" label="Edit Hostel" x-on:click="editing = !editing"
                                                  ::aria-expanded="editing" aria-controls="edit-hostel-{{ $hostel->id }}" />
                                @endaccess
                                @include('facilities.delete-record', ['destroyRoute' => 'hostel.destroy', 'parameters' => $hostel, 'confirmation' => 'Delete this hostel?'])
                            </div>
                        </div>

                        @access('hostel.update')
                            <div id="edit-hostel-{{ $hostel->id }}" x-cloak x-show="editing" class="border-t border-[var(--admin-border)] p-4">
                                @include('facilities.hostel-form', ['hostelRecord' => $hostel])
                            </div>
                        @endaccess
                    </article>
                @empty
                    <div class="dashboard-panel px-5 py-10 text-center text-sm text-[var(--admin-muted)] lg:col-span-2">No hostels yet.</div>
                @endforelse
            </div>
            @if($hostels->hasPages())
                <div class="dashboard-panel mt-4 px-4 py-3">{{ $hostels->links() }}</div>
            @endif
        </section>

        <div class="min-w-0 space-y-5">
            @access('hostel.store')
                <section class="dashboard-panel" aria-labelledby="add-hostel-heading">
                    <header class="dashboard-panel-header">
                        <h2 id="add-hostel-heading" class="flex items-center gap-3">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[var(--admin-accent-bg)] text-[var(--admin-accent-text)]" aria-hidden="true">
                                <x-sidebar-icon name="plus-circle" />
                            </span>
                            Add Hostel
                        </h2>
                    </header>
                    <div class="px-5 py-4">@include('facilities.hostel-form')</div>
                </section>
            @endaccess

            <section id="room-types" class="dashboard-panel" aria-labelledby="room-types-heading">
                <header class="dashboard-panel-header">
                    <h2 id="room-types-heading" class="flex items-center gap-3">
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[var(--admin-accent-bg)] text-[var(--admin-accent-text)]" aria-hidden="true">
                            <x-sidebar-icon name="tag" />
                        </span>
                        Room Types
                    </h2>
                </header>

                @access('hostel.room-types.store')
                    <form method="POST" action="{{ route('hostel.room-types.store') }}" class="flex items-end gap-2 border-b border-[var(--admin-border)] px-4 py-3">
                        @csrf
                        <label class="block min-w-0 flex-1 text-xs font-semibold text-[var(--admin-muted)]">
                            Name
                            <input type="text" name="name" required maxlength="100" placeholder="e.g. Double" class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                        </label>
                        <label class="block w-[4.5rem] shrink-0 text-xs font-semibold text-[var(--admin-muted)]">
                            Beds
                            <input type="number" name="capacity" required min="1" class="mt-1 block w-full rounded-lg border-gray-300 px-2 text-sm">
                        </label>
                        <button type="submit" class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Add</button>
                    </form>
                @endaccess

                <ul class="divide-y divide-[var(--admin-border)]">
                    @forelse($roomTypes as $type)
                        <li class="px-4 py-2.5" x-data="{ editing: @js(old('form_key') === $type->id) }">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0 [overflow-wrap:anywhere]">
                                    <p class="text-sm font-semibold">{{ $type->name }}</p>
                                    <p class="mt-0.5 text-xs text-[var(--admin-muted)]">{{ $type->capacity }} {{ Str::plural('bed', $type->capacity) }}</p>
                                </div>
                                <div class="row-actions shrink-0">
                                    <x-record-status-switch :record="$type" />
                                    @access('hostel.room-types.update')
                                        <x-row-action icon="edit" label="Edit Type" x-on:click="editing = !editing"
                                                      ::aria-expanded="editing" aria-controls="edit-room-type-{{ $type->id }}" />
                                    @endaccess
                                    @include('facilities.delete-record', ['destroyRoute' => 'hostel.room-types.destroy', 'parameters' => $type, 'confirmation' => 'Delete this room type?'])
                                </div>
                            </div>

                            @access('hostel.room-types.update')
                                <form id="edit-room-type-{{ $type->id }}" x-cloak x-show="editing" method="POST"
                                      action="{{ route('hostel.room-types.update', $type) }}" class="mt-3 space-y-2 rounded-lg border border-[var(--admin-border)] bg-[var(--admin-inset)] p-3">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="form_key" value="{{ $type->id }}">
                                    <label class="block text-sm text-gray-700">Name
                                        <input name="name" required maxlength="100" value="{{ old('form_key') === $type->id ? old('name') : $type->name }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                                    </label>
                                    <label class="block text-sm text-gray-700">Beds
                                        <input name="capacity" type="number" required min="1" value="{{ old('form_key') === $type->id ? old('capacity') : $type->capacity }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                                    </label>
                                    <button type="submit" class="rounded-lg bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">Save Type</button>
                                </form>
                            @endaccess
                        </li>
                    @empty
                        <li class="px-4 py-5 text-center text-sm text-[var(--admin-muted)]">No room types yet.</li>
                    @endforelse
                </ul>

                @if($roomTypes->hasPages())
                    <div class="border-t border-[var(--admin-border)] px-4 py-3">{{ $roomTypes->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
