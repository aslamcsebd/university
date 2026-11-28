<x-app-layout>
    <x-slot name="title">Buildings</x-slot>
    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { campus_id: '', name: '', floors: 1, description: '' },
        openCreate() { this.mode = 'create'; this.id = null; this.form = { campus_id: '', name: '', floors: 1, description: '' }; this.open = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ campus_id: '', name: '', floors: 1, description: '' }, data); this.open = true; }
    }">
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Buildings</h1><p class="text-sm text-gray-500 mt-1">Manage campus buildings</p></div>
        @access('buildings.create')
        <button type="button" @click="openCreate()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Building
        </button>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search buildings..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <select name="campus" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Campuses</option>
                @foreach($campuses as $c)<option value="{{ $c->id }}" {{ request('campus') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">Filter</button>
            @if(request()->hasAny(['search','campus']))@access('buildings.index')
<a href="{{ route('buildings.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm">Clear</a>
        @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Name</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Campus</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Floors</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Rooms</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($buildings as $building)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $building->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $building->campus?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $building->floors }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $building->rooms_count }}</td>
                    <td class="px-5 py-3"><x-record-status-switch :record="$building" /></td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @access('buildings.edit')
                            <button type="button" class="row-action" title="Edit"
                                    @click="openEdit('{{ $building->id }}', {{ \Illuminate\Support\Js::from($building->only(['campus_id','name','floors','description'])) }})">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            @endaccess
                            @access('buildings.destroy')
                            <form method="POST" action="{{ route('buildings.destroy', $building) }}" data-confirm="Delete this building?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-12 text-center text-gray-400">No buildings yet. @access('buildings.create')
<button type="button" @click="openCreate()" class="text-blue-600">Add one →</button>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($buildings->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $buildings->links() }}</div>@endif
    </div>

    {{-- Create / Edit Building Modal --}}
    @access('buildings.create')
    <div :class="open ? '' : 'hidden'" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 sticky top-0 bg-white">
                <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Building' : 'Add Building'"></h2>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            @access('buildings.update')
            <form :action="mode === 'edit' ? '{{ url('/buildings') }}/' + id : '{{ route('buildings.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Campus <span class="text-red-500">*</span></label>
                        <select name="campus_id" x-model="form.campus_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('campus_id') border-red-400 @enderror">
                            <option value="">— Select Campus —</option>
                            @foreach($campuses as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                        @error('campus_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Building Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="form.name" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 @enderror">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Number of Floors</label>
                        <input type="number" name="floors" x-model="form.floors" min="1"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" x-model="form.description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </div>
                <div class="flex justify-between gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" @click="open = false"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="mode === 'edit' ? 'Update Building' : 'Create Building'"></span>
                    </button>
                </div>
            </form>
            @endaccess
        </div>
    </div>
    @endaccess
    </div>

</x-app-layout>