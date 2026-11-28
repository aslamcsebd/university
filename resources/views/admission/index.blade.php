<x-app-layout>
    <x-slot name="title">Admission Applications</x-slot>

    @php
        $filterKeys = ['search', 'status', 'program', 'session'];
        $filters = request()->only(['search', 'program', 'session']);
        $hasFilters = request()->anyFilled($filterKeys);
        $field = 'mt-1 block w-full min-w-0 rounded-lg border-gray-300 text-sm focus:border-[var(--admin-focus)] focus:ring-blue-500';
        $label = 'block text-xs font-semibold text-[var(--admin-muted)]';
        $secondary = 'inline-flex items-center justify-center gap-2 rounded-lg border border-[var(--admin-border)] bg-[var(--admin-surface)] px-4 py-2 text-sm font-semibold text-[var(--admin-accent-text)] hover:bg-[var(--admin-inset)]';
    @endphp

    <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl">Admission Applications</h1>
        <div class="flex flex-wrap gap-2">
            @access('admission.statuses.index')
                <a href="{{ route('admission.statuses.index') }}" class="{{ $secondary }}">
                    <x-sidebar-icon name="adjustments" aria-hidden="true" />
                    Status Types
                </a>
            @endaccess
            @access('admissions.store')
                <button type="button" aria-haspopup="dialog" x-data x-on:click="$dispatch('open-modal', 'create-admission')"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    <x-sidebar-icon name="plus-circle" aria-hidden="true" />
                    New Application
                </button>
            @endaccess
        </div>
    </header>

    @access('admissions.index')
        @if($statuses->isNotEmpty())
            <section class="mb-5" aria-labelledby="admission-summary-heading">
                <h2 id="admission-summary-heading" class="mb-2 text-sm font-semibold text-[var(--admin-muted)]">All applications by status</h2>
                <div class="dashboard-metrics">
                    @foreach($statuses as $status)
                        @php $selected = request('status') === $status->id; @endphp
                        <x-stat-card :label="$status->name" :value="number_format($status->applications_count)"
                                     :accent="$status->color" icon-name="clipboard-list" compact
                                     :href="route('admissions.index', $selected ? $filters : $filters + ['status' => $status->id])"
                                     :aria-current="$selected ? 'true' : null"
                                     :class="$selected ? 'dashboard-metric ring-2 ring-[var(--admin-focus)]' : 'dashboard-metric'" />
                    @endforeach
                </div>
            </section>
        @endif
    @endaccess

    <section class="dashboard-panel overflow-hidden" aria-labelledby="admission-list-heading">
        <header class="dashboard-panel-header">
            <h2 id="admission-list-heading" class="flex items-center gap-3">
                <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[var(--admin-accent-bg)] text-[var(--admin-accent-text)]" aria-hidden="true">
                    <x-sidebar-icon name="identification" />
                </span>
                Applications
            </h2>
            <span class="text-xs font-medium tabular-nums text-[var(--admin-muted)]">
                {{ number_format($applications->total()) }} {{ Str::plural('result', $applications->total()) }}
            </span>
        </header>

        <form method="GET" action="{{ route('admissions.index') }}" class="flex flex-wrap items-end gap-3 border-b border-[var(--admin-border)] px-4 py-4">
            <div class="min-w-48 flex-[2]">
                <label for="admission-search" class="{{ $label }}">Search</label>
                <input id="admission-search" type="search" name="search" value="{{ request('search') }}"
                       placeholder="Applicant name or email" class="{{ $field }}">
            </div>
            <div class="min-w-32 flex-1">
                <label for="admission-status" class="{{ $label }}">Status</label>
                <select id="admission-status" name="status" class="{{ $field }}">
                    <option value="">All statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}" @selected(request('status') === $status->id)>{{ $status->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-36 flex-1">
                <label for="admission-program" class="{{ $label }}">Program</label>
                <select id="admission-program" name="program" class="{{ $field }}">
                    <option value="">All programs</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}" @selected(request('program') === $program->id)>{{ $program->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-36 flex-1">
                <label for="admission-session" class="{{ $label }}">Session</label>
                <select id="admission-session" name="session" class="{{ $field }}">
                    <option value="">All sessions</option>
                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}" @selected(request('session') === $session->id)>{{ $session->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Filter</button>
                @if($hasFilters)
                    @access('admissions.index')
                        <a href="{{ route('admissions.index') }}" class="{{ $secondary }}">Clear</a>
                    @endaccess
                @endif
            </div>
        </form>

        @if($applications->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-sm" aria-labelledby="admission-list-heading">
                    <thead class="bg-[var(--admin-inset)] text-xs text-[var(--admin-muted)]">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Applicant</th>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Program &amp; Session</th>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Status</th>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Applied</th>
                            <th scope="col" class="px-4 py-3 text-left font-semibold">Active</th>
                            <th scope="col" class="row-action-heading px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--admin-border)]">
                        @foreach($applications as $application)
                            <tr class="hover:bg-[var(--admin-inset)]">
                                <th scope="row" class="px-4 py-3 text-left font-normal [overflow-wrap:anywhere]">
                                    <span class="block font-semibold">{{ $application->applicant_name }}</span>
                                    <span class="mt-0.5 block text-xs text-[var(--admin-muted)]">{{ $application->email }}</span>
                                </th>
                                <td class="px-4 py-3 [overflow-wrap:anywhere]">
                                    <span class="block">{{ $application->program?->name ?? '—' }}</span>
                                    @if($application->academicSession)
                                        <span class="mt-0.5 block text-xs text-[var(--admin-muted)]">{{ $application->academicSession->name }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($status = $application->admissionStatus)
                                        @php $color = preg_match('/\A#[a-f0-9]{3}(?:[a-f0-9]{3})?\z/i', (string) $status->color) ? $status->color : 'var(--admin-muted)'; @endphp
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-[var(--admin-inset)] px-2 py-1 text-xs font-semibold">
                                            <span class="size-2 shrink-0 rounded-full" style="background-color: {{ $color }}" aria-hidden="true"></span>
                                            {{ $status->name }}
                                        </span>
                                    @else
                                        <span class="text-[var(--admin-muted)]">—</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 tabular-nums text-[var(--admin-muted)]">
                                    <time datetime="{{ $application->created_at->toDateString() }}">{{ $application->created_at->format('d M Y') }}</time>
                                </td>
                                <td class="px-4 py-3"><x-record-status-switch :record="$application" /></td>
                                <td class="row-action-cell px-4 py-3">
                                    <div class="row-actions">
                                        @access('admissions.show')
                                            <x-row-action icon="view" label="View Application" href="{{ route('admissions.show', $application) }}" />
                                        @endaccess
                                        @access('admissions.destroy')
                                            <form method="POST" action="{{ route('admissions.destroy', $application) }}" data-confirm="Delete this application?">
                                                @csrf
                                                @method('DELETE')
                                                <x-row-action icon="delete" label="Delete Application" type="submit" />
                                            </form>
                                        @endaccess
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="px-5 py-10 text-center text-sm text-[var(--admin-muted)]">
                {{ $hasFilters ? 'No applications match these filters.' : 'No applications to display.' }}
            </p>
        @endif
        @if($applications->hasPages())
            <div class="border-t border-[var(--admin-border)] px-5 py-4">{{ $applications->links() }}</div>
        @endif
    </section>

    @access('admissions.store')
        <x-modal name="create-admission" :show="$errors->any()" max-width="xl" focusable>
            <div role="dialog" aria-modal="true" aria-labelledby="new-admission-heading" class="dashboard-panel">
                <header class="dashboard-panel-header">
                    <h2 id="new-admission-heading">New Admission Application</h2>
                </header>
                <form method="POST" action="{{ route('admissions.store') }}">
                    @csrf
                    <div class="grid gap-4 px-5 py-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="applicant-name" class="{{ $label }}">Applicant Name</label>
                            <input id="applicant-name" type="text" name="applicant_name" maxlength="255" value="{{ old('applicant_name') }}" required class="{{ $field }}">
                            <x-input-error :messages="$errors->get('applicant_name')" class="mt-1 dark:text-red-300" />
                        </div>

                        @foreach([
                            'email' => ['Email', 'email', true],
                            'phone' => ['Phone', 'tel', false],
                            'dob' => ['Date of Birth', 'date', false],
                        ] as $name => [$caption, $type, $required])
                            <div>
                                <label for="applicant-{{ $name }}" class="{{ $label }}">{{ $caption }}</label>
                                <input id="applicant-{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}"
                                       @required($required) @if($name === 'phone') maxlength="30" @endif class="{{ $field }}">
                                <x-input-error :messages="$errors->get($name)" class="mt-1 dark:text-red-300" />
                            </div>
                        @endforeach

                        <div>
                            <label for="applicant-program" class="{{ $label }}">Program</label>
                            <select id="applicant-program" name="program_id" required class="{{ $field }}">
                                <option value="">Select program</option>
                                @foreach($programs as $program)
                                    <option value="{{ $program->id }}" @selected(old('program_id') === $program->id)>{{ $program->name }} ({{ $program->level }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('program_id')" class="mt-1 dark:text-red-300" />
                        </div>
                        <div>
                            <label for="applicant-session" class="{{ $label }}">Academic Session</label>
                            <select id="applicant-session" name="academic_session_id" class="{{ $field }}">
                                <option value="">Select session</option>
                                @foreach($sessions as $session)
                                    <option value="{{ $session->id }}" @selected(old('academic_session_id') === $session->id)>{{ $session->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('academic_session_id')" class="mt-1 dark:text-red-300" />
                        </div>

                        @foreach(['address' => 'Address', 'remarks' => 'Remarks'] as $name => $caption)
                            <div class="sm:col-span-2">
                                <label for="applicant-{{ $name }}" class="{{ $label }}">{{ $caption }}</label>
                                <textarea id="applicant-{{ $name }}" name="{{ $name }}" rows="2" class="{{ $field }}">{{ old($name) }}</textarea>
                                <x-input-error :messages="$errors->get($name)" class="mt-1 dark:text-red-300" />
                            </div>
                        @endforeach
                    </div>
                    <footer class="flex justify-end gap-2 border-t border-[var(--admin-border)] px-5 py-4">
                        <button type="button" x-on:click="$dispatch('close-modal', 'create-admission')" class="{{ $secondary }}">Cancel</button>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Submit Application</button>
                    </footer>
                </form>
            </div>
        </x-modal>
    @endaccess
</x-app-layout>
