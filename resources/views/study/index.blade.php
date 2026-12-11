<x-app-layout>
    <x-slot name="title">Study Materials</x-slot>

    @php
        $column = 'px-4 py-3 text-left text-base font-bold text-blue-900 dark:text-blue-200';
        $field = 'block w-full min-w-0 rounded-lg border-[var(--admin-border)] bg-[var(--admin-surface)] px-3 py-2 text-sm text-[var(--admin-ink)] focus:border-[var(--admin-focus)] focus:ring-blue-500';
        $label = 'mb-1 block text-xs font-semibold text-[var(--admin-muted)]';
    @endphp

    <div x-data="{ modal: null }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Study Materials</h1>
                <p class="mt-1 text-sm text-[var(--admin-muted)]">Manage course resources and assignments.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @access('study-materials.contents.store')
                <button type="button" @click="modal = 'material'" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Upload Material
                </button>
                @endaccess
                @access('study-materials.assignments.store')
                <button type="button" @click="modal = 'assignment'" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Create Assignment
                </button>
                @endaccess
            </div>
        </header>

        <nav class="mb-4 flex gap-1 border-b border-gray-200">
            <a href="{{ route('study-materials.index', ['tab' => 'materials']) }}"
               class="-mb-px border-b-2 px-4 py-2 text-sm font-medium {{ $tab === 'materials' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Materials @if($tab === 'materials')<span class="ml-1 text-xs">({{ number_format($contents->total()) }})</span>@endif
            </a>
            <a href="{{ route('study-materials.index', ['tab' => 'assignments']) }}"
               class="-mb-px border-b-2 px-4 py-2 text-sm font-medium {{ $tab === 'assignments' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Assignments @if($tab === 'assignments')<span class="ml-1 text-xs">({{ number_format($assignments->total()) }})</span>@endif
            </a>
            <a href="{{ route('study-materials.index', ['tab' => 'types']) }}"
               class="-mb-px border-b-2 px-4 py-2 text-sm font-medium {{ $tab === 'types' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Content Types @if($tab === 'types')<span class="ml-1 text-xs">({{ number_format($types->total()) }})</span>@endif
            </a>
        </nav>

        {{-- Materials --}}
        @if($tab === 'materials')
        <div>
            <section class="dashboard-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                            <tr>
                                <th class="{{ $column }}">Title &amp; Course</th>
                                <th class="{{ $column }}">Type</th>
                                <th class="{{ $column }}">Size</th>
                                <th class="{{ $column }}">Active</th>
                                <th class="{{ $column }} row-action-heading">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-border)]">
                            @forelse($contents as $content)
                            <tr class="hover:bg-[var(--admin-inset)]">
                                <td class="break-words px-4 py-3">
                                    <p class="font-semibold">{{ $content->title }}</p>
                                    @if($courseName = $content->sessionCourse?->course?->name)
                                        <p class="mt-0.5 text-xs text-[var(--admin-muted)]">{{ $courseName }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-block rounded-md bg-[var(--admin-accent-bg)] px-2 py-1 text-xs font-medium text-[var(--admin-accent-text)]">{{ $content->contentType?->name ?? 'General' }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 tabular-nums text-[var(--admin-muted)]">{{ $content->file_size ?? '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3"><x-record-status-switch :record="$content" /></td>
                                <td class="row-action-cell px-4 py-3">
                                    @access('study-materials.contents.destroy')
                                    <form method="POST" action="{{ route('study-materials.contents.destroy', $content) }}" data-confirm="Delete?">
                                        @csrf @method('DELETE')
                                        <x-row-action icon="delete" label="Delete" type="submit" />
                                    </form>
                                    @endaccess
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-[var(--admin-muted)]">No materials yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($contents->hasPages())
                    <div class="border-t border-[var(--admin-border)] px-5 py-4">{{ $contents->links() }}</div>
                @endif
            </section>
        </div>
        @endif

        {{-- Assignments --}}
        @if($tab === 'assignments')
        <div>
            <section class="dashboard-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                            <tr>
                                <th class="{{ $column }}">Title &amp; Course</th>
                                <th class="{{ $column }} whitespace-nowrap">Due Date</th>
                                <th class="{{ $column }}">Marks</th>
                                <th class="{{ $column }}">Active</th>
                                <th class="{{ $column }} row-action-heading">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-border)]">
                            @forelse($assignments as $assignment)
                            <tr class="hover:bg-[var(--admin-inset)]">
                                <td class="break-words px-4 py-3">
                                    <p class="font-semibold">{{ $assignment->title }}</p>
                                    @if($courseName = $assignment->sessionCourse?->course?->name)
                                        <p class="mt-0.5 text-xs text-[var(--admin-muted)]">{{ $courseName }}</p>
                                    @endif
                                </td>
                                <td @class([
                                    'whitespace-nowrap px-4 py-3 tabular-nums',
                                    'font-medium text-red-700 dark:text-red-300' => $assignment->due_date->isPast(),
                                    'text-[var(--admin-muted)]' => ! $assignment->due_date->isPast(),
                                ])>
                                    <time datetime="{{ $assignment->due_date->toDateString() }}">{{ $assignment->due_date->format('d M Y') }}</time>
                                </td>
                                <td class="px-4 py-3 tabular-nums text-[var(--admin-muted)]">{{ $assignment->max_marks ?? '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3"><x-record-status-switch :record="$assignment" /></td>
                                <td class="row-action-cell px-4 py-3">
                                    @access('study-materials.assignments.destroy')
                                    <form method="POST" action="{{ route('study-materials.assignments.destroy', $assignment) }}" data-confirm="Delete?">
                                        @csrf @method('DELETE')
                                        <x-row-action icon="delete" label="Delete" type="submit" />
                                    </form>
                                    @endaccess
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-[var(--admin-muted)]">No assignments yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($assignments->hasPages())
                    <div class="border-t border-[var(--admin-border)] px-5 py-4">{{ $assignments->links() }}</div>
                @endif
            </section>
        </div>
        @endif

        {{-- Content Types --}}
        @if($tab === 'types')
        <div>
            <x-name-records id="content-types" title="Content Types" :records="$types" store-route="study-materials.types.store" icon="tag" />
        </div>
        @endif

        {{-- Upload Material Modal --}}
        @access('study-materials.contents.store')
        <div x-show="modal === 'material'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = null"></div>
            <div class="relative w-full max-w-lg rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Upload Material</h2>
                    <button type="button" @click="modal = null" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form x-modal-form="modal === 'material'" data-modal-reset method="POST" action="{{ route('study-materials.contents.store') }}" enctype="multipart/form-data" class="space-y-3 px-6 py-4">
                    @csrf
                    <div>
                        <label for="material-title" class="{{ $label }}">Title *</label>
                        <input id="material-title" name="title" type="text" maxlength="255" required class="{{ $field }}">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="min-w-0">
                            <label for="material-course" class="{{ $label }}">Course *</label>
                            <select id="material-course" name="session_course_id" required class="{{ $field }}">
                                <option value="">Select course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->course?->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="min-w-0">
                            <label for="material-type" class="{{ $label }}">Type</label>
                            <select id="material-type" name="content_type_id" class="{{ $field }}">
                                <option value="">General</option>
                                @foreach($typeOptions as $typeId => $typeName)
                                    <option value="{{ $typeId }}">{{ $typeName }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="material-file" class="{{ $label }}">File</label>
                        <input id="material-file" name="file" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.mp4"
                               class="block w-full min-w-0 rounded-lg border border-dashed border-[var(--admin-border)] px-2 py-2 text-xs text-[var(--admin-muted)] file:mr-2 file:rounded-md file:border-0 file:bg-[var(--admin-accent-bg)] file:px-2.5 file:py-1 file:font-semibold file:text-[var(--admin-accent-text)]">
                        <p class="mt-1 text-xs text-[var(--admin-muted)]">PDF, Word, PowerPoint, ZIP, or MP4. Up to 50 MB.</p>
                    </div>
                    <div data-modal-actions class="flex justify-end gap-2 border-t border-gray-100 pt-3">
                        <button type="button" @click="modal = null" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Upload Material</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess

        {{-- Create Assignment Modal --}}
        @access('study-materials.assignments.store')
        <div x-show="modal === 'assignment'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = null"></div>
            <div class="relative w-full max-w-lg rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Create Assignment</h2>
                    <button type="button" @click="modal = null" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form x-modal-form="modal === 'assignment'" data-modal-reset method="POST" action="{{ route('study-materials.assignments.store') }}" class="space-y-3 px-6 py-4">
                    @csrf
                    <div>
                        <label for="assignment-title" class="{{ $label }}">Title *</label>
                        <input id="assignment-title" name="title" type="text" maxlength="255" required class="{{ $field }}">
                    </div>
                    <div>
                        <label for="assignment-course" class="{{ $label }}">Course *</label>
                        <select id="assignment-course" name="session_course_id" required class="{{ $field }}">
                            <option value="">Select course</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->course?->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="assignment-due-date" class="{{ $label }}">Due Date *</label>
                            <input id="assignment-due-date" name="due_date" type="date" required class="{{ $field }}">
                        </div>
                        <div>
                            <label for="assignment-marks" class="{{ $label }}">Max Marks</label>
                            <input id="assignment-marks" name="max_marks" type="number" min="0" step="0.5" class="{{ $field }}">
                        </div>
                    </div>
                    <div data-modal-actions class="flex justify-end gap-2 border-t border-gray-100 pt-3">
                        <button type="button" @click="modal = null" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Assignment</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>