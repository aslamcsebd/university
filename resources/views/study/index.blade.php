<x-app-layout>
    <x-slot name="title">Study Materials</x-slot>

    @php
        $column = 'px-4 py-2.5 text-left font-semibold';
        $field = 'block w-full min-w-0 rounded-lg border-[var(--admin-border)] bg-[var(--admin-surface)] px-3 py-2 text-sm text-[var(--admin-ink)] focus:border-[var(--admin-focus)] focus:ring-blue-500';
        $label = 'mb-1 block text-xs font-semibold text-[var(--admin-muted)]';
    @endphp

    <header class="mb-6">
        <h1 class="text-2xl">Study Materials</h1>
        <p class="mt-1 text-sm text-[var(--admin-muted)]">Manage course resources and assignments.</p>
    </header>

    <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,2fr)_minmax(300px,1fr)]">
        <div class="min-w-0 space-y-5">
            <section class="dashboard-panel overflow-hidden" aria-labelledby="study-materials-heading">
                <header class="dashboard-panel-header">
                    <h2 id="study-materials-heading" class="flex items-center gap-3">
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[var(--admin-accent-bg)] text-[var(--admin-accent-text)]" aria-hidden="true">
                            <x-sidebar-icon name="book-open" />
                        </span>
                        Materials
                    </h2>
                    <span class="text-xs font-medium tabular-nums text-[var(--admin-muted)]">{{ number_format($contents->total()) }} total</span>
                </header>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" aria-labelledby="study-materials-heading">
                        <thead class="bg-[var(--admin-inset)] text-xs text-[var(--admin-muted)]">
                            <tr>
                                <th scope="col" class="{{ $column }}">Title &amp; Course</th>
                                <th scope="col" class="{{ $column }}">Type</th>
                                <th scope="col" class="{{ $column }}">Size</th>
                                <th scope="col" class="{{ $column }}">Active</th>
                                <th scope="col" class="{{ $column }} row-action-heading">Actions</th>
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
                                        <span class="inline-block rounded-md bg-[var(--admin-accent-bg)] px-2 py-1 text-xs font-medium text-[var(--admin-accent-text)]">
                                            {{ $content->contentType?->name ?? 'General' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 tabular-nums text-[var(--admin-muted)]">{{ $content->file_size ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3"><x-record-status-switch :record="$content" /></td>
                                    <td class="row-action-cell px-4 py-3">
                                        @access('study-materials.contents.destroy')
                                            <form method="POST" action="{{ route('study-materials.contents.destroy', $content) }}" data-confirm="Delete?">
                                                @csrf
                                                @method('DELETE')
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

            <section class="dashboard-panel overflow-hidden" aria-labelledby="study-assignments-heading">
                <header class="dashboard-panel-header">
                    <h2 id="study-assignments-heading" class="flex items-center gap-3">
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[var(--admin-accent-bg)] text-[var(--admin-accent-text)]" aria-hidden="true">
                            <x-sidebar-icon name="clipboard-list" />
                        </span>
                        Assignments
                    </h2>
                    <span class="text-xs font-medium tabular-nums text-[var(--admin-muted)]">{{ number_format($assignments->total()) }} total</span>
                </header>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" aria-labelledby="study-assignments-heading">
                        <thead class="bg-[var(--admin-inset)] text-xs text-[var(--admin-muted)]">
                            <tr>
                                <th scope="col" class="{{ $column }}">Title &amp; Course</th>
                                <th scope="col" class="{{ $column }} whitespace-nowrap">Due Date</th>
                                <th scope="col" class="{{ $column }}">Marks</th>
                                <th scope="col" class="{{ $column }}">Active</th>
                                <th scope="col" class="{{ $column }} row-action-heading">Actions</th>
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
                                                @csrf
                                                @method('DELETE')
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

        <div class="min-w-0 space-y-5">
            @access('study-materials.contents.store')
                <section class="dashboard-panel overflow-hidden" aria-labelledby="study-upload-heading">
                    <header class="dashboard-panel-header bg-[var(--admin-inset)]">
                        <h2 id="study-upload-heading" class="flex items-center gap-3">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[var(--admin-accent-bg)] text-[var(--admin-accent-text)]" aria-hidden="true">
                                <x-sidebar-icon name="document-add" />
                            </span>
                            Upload Material
                        </h2>
                    </header>
                    <form method="POST" action="{{ route('study-materials.contents.store') }}" enctype="multipart/form-data" class="space-y-3 px-5 py-4">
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
                            <input id="material-file" name="file" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.mp4" aria-describedby="material-file-hint"
                                   class="block w-full min-w-0 rounded-lg border border-dashed border-[var(--admin-border)] px-2 py-2 text-xs text-[var(--admin-muted)] file:mr-2 file:rounded-md file:border-0 file:bg-[var(--admin-accent-bg)] file:px-2.5 file:py-1 file:font-semibold file:text-[var(--admin-accent-text)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--admin-focus)]">
                            <p id="material-file-hint" class="mt-1 text-xs text-[var(--admin-muted)]">PDF, Word, PowerPoint, ZIP, or MP4. Up to 50 MB.</p>
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Upload Material</button>
                    </form>
                </section>
            @endaccess

            @access('study-materials.assignments.store')
                <section class="dashboard-panel overflow-hidden" aria-labelledby="study-create-heading">
                    <header class="dashboard-panel-header bg-[var(--admin-inset)]">
                        <h2 id="study-create-heading" class="flex items-center gap-3">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[var(--admin-accent-bg)] text-[var(--admin-accent-text)]" aria-hidden="true">
                                <x-sidebar-icon name="pencil-alt" />
                            </span>
                            Create Assignment
                        </h2>
                    </header>
                    <form method="POST" action="{{ route('study-materials.assignments.store') }}" class="space-y-3 px-5 py-4">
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
                        <button type="submit" class="w-full rounded-lg border border-[var(--admin-border)] bg-[var(--admin-accent-bg)] px-4 py-2 text-sm font-semibold text-[var(--admin-accent-text)] hover:border-[var(--admin-focus)]">Create Assignment</button>
                    </form>
                </section>
            @endaccess

            <x-name-records id="content-types" title="Content Types" :records="$types" store-route="study-materials.types.store" icon="tag" />
        </div>
    </div>
</x-app-layout>
