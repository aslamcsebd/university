<x-app-layout>
    <x-slot name="title">Academic Sessions</x-slot>
    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { name: '', start_date: '', end_date: '', is_current: false },
        openCreate() { this.mode = 'create'; this.id = null; this.form = { name: '', start_date: '', end_date: '', is_current: false }; this.open = true; },
        openEdit(id, data) { data = Object.assign({ name: '', start_date: '', end_date: '', is_current: false }, data); data.is_current = !!data.is_current; this.mode = 'edit'; this.id = id; this.form = data; this.open = true; }
    }">
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Academic Sessions</h1><p class="text-sm text-gray-500 mt-1">Manage academic years and semesters</p></div>
        @access('sessions.create')
        <button type="button" @click="openCreate()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Session
        </button>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Session Name</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Start Date</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">End Date</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Semesters</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Current</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Active</th>
                    <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($sessions as $session)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $session->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $session->start_date->format('d M Y') }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $session->end_date->format('d M Y') }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $session->semesters_count }}</td>
                    <td class="px-5 py-3">
                        @if($session->is_current)<span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">Current</span>@else<span class="text-gray-400 text-xs">—</span>@endif
                    </td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$session" /></td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @access('sessions.edit')
                            <button type="button" class="row-action" title="Edit"
                                    @click="openEdit('{{ $session->id }}', {{ \Illuminate\Support\Js::from(['name' => $session->name, 'start_date' => $session->start_date?->format('Y-m-d'), 'end_date' => $session->end_date?->format('Y-m-d'), 'is_current' => $session->is_current]) }})">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            @endaccess
                            @access('sessions.destroy')
                            <form method="POST" action="{{ route('sessions.destroy', $session) }}" data-confirm="Delete this session?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400">No sessions yet. @access('sessions.create')
<button type="button" @click="openCreate()" class="text-blue-600">Add one →</button>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($sessions->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $sessions->links() }}</div>@endif
    </div>

    {{-- Create / Edit Session Modal --}}
    @access('sessions.create')
    <div :class="open ? '' : 'hidden'" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 sticky top-0 bg-white">
                <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Academic Session' : 'Add Academic Session'"></h2>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            @access('sessions.update')
            <form :action="mode === 'edit' ? '{{ url('/sessions') }}/' + id : '{{ route('sessions.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Session Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="form.name" required placeholder="e.g. 2025-2026"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 @enderror">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
                            <input type="date" name="start_date" x-model="form.start_date" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('start_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">End Date <span class="text-red-500">*</span></label>
                            <input type="date" name="end_date" x-model="form.end_date" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('end_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_current" id="is_current" value="1" x-model="form.is_current" class="rounded border-gray-300 text-blue-600">
                        <label for="is_current" class="text-sm text-gray-700">Set as Current Session</label>
                    </div>
                </div>
                <div class="flex justify-between gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" @click="open = false"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="mode === 'edit' ? 'Update Session' : 'Create Session'"></span>
                    </button>
                </div>
            </form>
            @endaccess
        </div>
    </div>
    @endaccess
    </div>

</x-app-layout>