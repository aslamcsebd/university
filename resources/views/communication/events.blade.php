<x-app-layout>
    <x-slot name="title">Events</x-slot>

    <header class="mb-6 flex items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Events</h1>
            <p class="mt-1 text-sm text-gray-500">Manage university events and announcements.</p>
        </div>
        @access('events.store')
            <button type="button" x-data x-on:click="$dispatch('open-modal', 'create-event')"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                <x-sidebar-icon name="plus-circle" aria-hidden="true" />
                Create Event
            </button>
        @endaccess
    </header>

    <section class="dashboard-panel overflow-hidden" aria-label="Event list">
        @if($events->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[var(--admin-inset)] text-xs text-[var(--admin-muted)]">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Event</th>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Starts</th>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Ends</th>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Location</th>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Audience</th>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Publication</th>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Active</th>
                            @access('events.destroy')
                                <th scope="col" class="row-action-heading px-4 py-3 font-semibold">Actions</th>
                            @endaccess
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--admin-border)]">
                        @foreach($events as $event)
                            <tr class="hover:bg-[var(--admin-inset)]">
                                <th scope="row" class="px-4 py-3 text-left font-semibold [overflow-wrap:anywhere]">{{ $event->title }}</th>
                                <td class="whitespace-nowrap px-4 py-3 tabular-nums text-[var(--admin-muted)]">
                                    <time datetime="{{ $event->start_at->toIso8601String() }}">{{ $event->start_at->format('d M Y, H:i') }}</time>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 tabular-nums text-[var(--admin-muted)]">
                                    <time datetime="{{ $event->end_at->toIso8601String() }}">{{ $event->end_at->format('d M Y, H:i') }}</time>
                                </td>
                                <td class="px-4 py-3 text-[var(--admin-muted)] [overflow-wrap:anywhere]">{{ $event->location ?: '—' }}</td>
                                <td class="px-4 py-3 text-[var(--admin-muted)]">{{ ucfirst($event->audience) }}</td>
                                <td class="px-4 py-3">
                                    <span @class([
                                        'inline-flex rounded-md px-2 py-1 text-xs font-medium',
                                        'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' => $event->is_published,
                                        'bg-amber-50 text-amber-800 dark:bg-amber-950 dark:text-amber-300' => ! $event->is_published,
                                    ])>{{ $event->is_published ? 'Published' : 'Draft' }}</span>
                                </td>
                                <td class="px-4 py-3"><x-record-status-switch :record="$event" /></td>
                                @access('events.destroy')
                                    <td class="row-action-cell px-4 py-3">
                                        <form method="POST" action="{{ route('events.destroy', $event) }}" data-confirm="Delete this event?">
                                            @csrf
                                            @method('DELETE')
                                            <x-row-action icon="delete" label="Delete event" type="submit" />
                                        </form>
                                    </td>
                                @endaccess
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="px-5 py-10 text-center text-sm text-[var(--admin-muted)]">No events to display.</p>
        @endif
        @if($events->hasPages())
            <div class="border-t border-[var(--admin-border)] px-5 py-4">{{ $events->links() }}</div>
        @endif
    </section>

    @access('events.store')
        <x-modal name="create-event" :show="$errors->any()" max-width="lg" focusable>
            <div role="dialog" aria-modal="true" aria-labelledby="create-event-heading" class="dashboard-panel">
                <header class="dashboard-panel-header">
                    <h2 id="create-event-heading">Create Event</h2>
                </header>
                <form x-modal-form="show" data-modal-reset method="POST" action="{{ route('events.store') }}">
                    @csrf
                    @php
                        $field = 'mt-1 block w-full min-w-0 rounded-lg border-gray-300 text-sm focus:border-[var(--admin-focus)] focus:ring-blue-500';
                        $label = 'block text-sm font-medium text-[var(--admin-ink)]';
                    @endphp

                    <div class="space-y-4 px-5 py-4">
                        <div>
                            <label for="event-title" class="{{ $label }}">Title</label>
                            <input id="event-title" type="text" name="title" maxlength="500" required data-modal-default="" value="{{ old('title') }}" class="{{ $field }}">
                            <x-input-error :messages="$errors->get('title')" data-modal-server-error="title" class="mt-1 dark:text-red-300" />
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="event-start" class="{{ $label }}">Starts</label>
                                <input id="event-start" type="datetime-local" name="start_at" required data-modal-default="" value="{{ old('start_at') }}" class="{{ $field }}">
                                <x-input-error :messages="$errors->get('start_at')" data-modal-server-error="start_at" class="mt-1 dark:text-red-300" />
                            </div>
                            <div>
                                <label for="event-end" class="{{ $label }}">Ends</label>
                                <input id="event-end" type="datetime-local" name="end_at" data-modal-at-or-after="start_at" required data-modal-default="" value="{{ old('end_at') }}" class="{{ $field }}">
                                <x-input-error :messages="$errors->get('end_at')" data-modal-server-error="end_at" class="mt-1 dark:text-red-300" />
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="event-location" class="{{ $label }}">Location</label>
                                <input id="event-location" type="text" name="location" maxlength="500" data-modal-default="" value="{{ old('location') }}" class="{{ $field }}">
                                <x-input-error :messages="$errors->get('location')" data-modal-server-error="location" class="mt-1 dark:text-red-300" />
                            </div>
                            <div>
                                <label for="event-audience" class="{{ $label }}">Audience</label>
                                <select id="event-audience" name="audience" class="{{ $field }}">
                                    @foreach(['all' => 'All', 'students' => 'Students', 'staff' => 'Staff', 'public' => 'Public'] as $value => $option)
                                        <option value="{{ $value }}" @selected(old('audience', 'all') === $value)>{{ $option }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('audience')" data-modal-server-error="audience" class="mt-1 dark:text-red-300" />
                            </div>
                        </div>
                        <div>
                            <label for="event-description" class="{{ $label }}">Description</label>
                            <textarea id="event-description" name="description" rows="2" class="{{ $field }}" data-modal-default="">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" data-modal-server-error="description" class="mt-1 dark:text-red-300" />
                        </div>
                        <div>
                            <input type="hidden" name="is_published" value="0">
                            <label class="flex items-center gap-2 text-sm font-medium">
                                <input name="is_published" type="checkbox" value="1" @checked(old('is_published', true)) class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                Publish immediately
                            </label>
                            <x-input-error :messages="$errors->get('is_published')" data-modal-server-error="is_published" class="mt-1 dark:text-red-300" />
                        </div>
                    </div>
                    <footer data-modal-actions class="flex justify-end gap-2 border-t border-[var(--admin-border)] px-5 py-4">
                        <button type="button" x-on:click="$dispatch('close-modal', 'create-event')"
                                class="rounded-lg border border-[var(--admin-border)] px-4 py-2 text-sm font-semibold hover:bg-[var(--admin-inset)]">Cancel</button>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Event</button>
                    </footer>
                </form>
            </div>
        </x-modal>
    @endaccess
</x-app-layout>
