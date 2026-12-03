<x-app-layout>
    <x-slot name="title">Rooms</x-slot>
    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { building_id: '', room_type_id: '', name: '', floor: 1, capacity: 30, has_projector: false, has_ac: false },
        bldOpen: false, bldQuery: '', rtOpen: false, rtQuery: '',
        buildings: @js($buildings->map(fn($b) => ['id' => $b->id, 'name' => $b->name.' ('.$b->campus?->name.')'])->values()),
        roomTypes: @js($roomTypes->map(fn($rt) => ['id' => $rt->id, 'name' => $rt->name])->values()),
        get bldMatches() { const q = this.bldQuery.trim().toLowerCase(); return q ? this.buildings.filter(b => b.name.toLowerCase().includes(q)) : this.buildings; },
        get bldLabel() { const b = this.buildings.find(b => String(b.id) === String(this.form.building_id)); return b ? b.name : ''; },
        chooseBld(b) { this.form.building_id = b.id; this.bldQuery = b.name; this.bldOpen = false; },
        get rtMatches() { const q = this.rtQuery.trim().toLowerCase(); return q ? this.roomTypes.filter(r => r.name.toLowerCase().includes(q)) : this.roomTypes; },
        get rtLabel() { const r = this.roomTypes.find(r => String(r.id) === String(this.form.room_type_id)); return r ? r.name : ''; },
        chooseRt(r) { this.form.room_type_id = r.id; this.rtQuery = r.name; this.rtOpen = false; },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { building_id: '', room_type_id: '', name: '', floor: 1, capacity: 30, has_projector: false, has_ac: false }; this.bldQuery = ''; this.rtQuery = ''; this.bldOpen = false; this.rtOpen = false; this.modalKey++; this.open = true; },
        openEdit(id, data) { data = Object.assign({ building_id: '', room_type_id: '', name: '', floor: 1, capacity: 30, has_projector: false, has_ac: false }, data); data.has_projector = !!data.has_projector; data.has_ac = !!data.has_ac; this.mode = 'edit'; this.id = id; this.form = data; this.bldQuery = this.bldLabel; this.rtQuery = this.rtLabel; this.bldOpen = false; this.rtOpen = false; this.modalKey++; this.open = true; }
    }">
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Rooms & Classrooms</h1><p class="text-sm text-gray-500 mt-1">Manage all rooms across buildings</p></div>
        @access('rooms.create')
        <button type="button" @click="openCreate()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Room
        </button>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search rooms..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <x-filter-search name="building" placeholder="Search building..." :options="$buildings->map(fn($b)=>['id'=>$b->id,'name'=>$b->name.' ('.$b->campus?->name.')'])" :selected="request('building')" />
            <x-search-button />
            @if(request()->hasAny(['search','building']))@access('rooms.index')
<a href="{{ route('rooms.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm">Clear</a>
        @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Room</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Building / Campus</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Type</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Floor</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Capacity</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Proj</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">AC</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rooms as $room)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $room->name }}</td>
                    <td class="px-5 py-3 text-gray-500"><p>{{ $room->building?->name }}</p><p class="text-xs text-gray-400">{{ $room->building?->campus?->name }}</p></td>
                    <td class="px-5 py-3 text-gray-500">{{ $room->roomType?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $room->floor }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $room->capacity }}</td>
                    <td class="px-5 py-3">{{ $room->has_projector ? 'Yes' : '—' }}</td>
                    <td class="px-5 py-3">{{ $room->has_ac ? 'Yes' : '—' }}</td>
                    <td class="px-5 py-3"><x-record-status-switch :record="$room" /></td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @access('rooms.edit')
                            <button type="button" class="row-action" title="Edit"
                                    @click="openEdit('{{ $room->id }}', {{ \Illuminate\Support\Js::from($room->only(['building_id','room_type_id','name','floor','capacity','has_projector','has_ac'])) }})">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            @endaccess
                            @access('rooms.destroy')
                            <form method="POST" action="{{ route('rooms.destroy', $room) }}" data-confirm="Delete this room?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="px-5 py-12 text-center text-gray-400">No rooms yet. @access('rooms.create')
<button type="button" @click="openCreate()" class="text-blue-600">Add one →</button>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($rooms->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $rooms->links() }}</div>@endif
    </div>

    {{-- Create / Edit Room Modal --}}
    @if(\App\Support\PermissionCatalog::canVisit(auth()->user(), 'rooms.store') || \App\Support\PermissionCatalog::canVisit(auth()->user(), 'rooms.update'))
    <div x-cloak :class="open ? '' : 'hidden'" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
        <div :key="modalKey" data-modal-panel class="relative bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Room' : 'Add Room'"></h2>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <hr class="border-gray-200">

            <form x-modal-form="open" :action="mode === 'edit' ? '{{ url('/rooms') }}/' + id : '{{ route('rooms.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                <div class="px-6 py-4 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Building <span class="text-red-500">*</span></label>
                            <div data-modal-picker class="relative" @click.outside="bldOpen = false">
                                <input data-modal-selection aria-required="true" type="text" x-model="bldQuery" @focus="bldOpen = true" @input="form.building_id = ''; bldOpen = true"
                                       placeholder="Search and select building..." autocomplete="off"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('building_id') border-red-400 @enderror">
                                <input x-effect="form.building_id; $dispatch('modal-field-change')" type="hidden" name="building_id" x-model="form.building_id">
                                <div x-show="bldOpen" x-cloak class="absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
                                    <template x-for="b in bldMatches" :key="b.id">
                                        <button type="button" @click="chooseBld(b)" class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50" :class="String(b.id) === String(form.building_id) ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-700'" x-text="b.name"></button>
                                    </template>
                                    <p x-show="bldMatches.length === 0" class="px-3 py-2 text-sm text-gray-400">No matches</p>
                                </div>
                            </div>
                            @error('building_id')<p data-modal-server-error="building_id" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Room Type</label>
                            <div class="relative" @click.outside="rtOpen = false">
                                <input type="text" x-model="rtQuery" @focus="rtOpen = true" @input="form.room_type_id = ''; rtOpen = true"
                                       placeholder="Search and select type..." autocomplete="off"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <input type="hidden" name="room_type_id" x-model="form.room_type_id">
                                <div x-show="rtOpen" x-cloak class="absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
                                    <template x-for="r in rtMatches" :key="r.id">
                                        <button type="button" @click="chooseRt(r)" class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50" :class="String(r.id) === String(form.room_type_id) ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-700'" x-text="r.name"></button>
                                    </template>
                                    <p x-show="rtMatches.length === 0" class="px-3 py-2 text-sm text-gray-400">No matches</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Room Name / Number <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="form.name" required placeholder="e.g. 101, Lab-A"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 @enderror">
                            @error('name')<p data-modal-server-error="name" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Floor</label>
                            <input type="number" name="floor" x-model="form.floor" min="0"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Capacity <span class="text-red-500">*</span></label>
                            <input type="number" name="capacity" x-model="form.capacity" required min="1"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="flex flex-col gap-2 justify-end">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="has_projector" id="has_projector" value="1" x-model="form.has_projector" class="rounded border-gray-300 text-blue-600">
                                <label for="has_projector" class="text-sm text-gray-700">Has Projector</label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="has_ac" id="has_ac" value="1" x-model="form.has_ac" class="rounded border-gray-300 text-blue-600">
                                <label for="has_ac" class="text-sm text-gray-700">Has AC</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div data-modal-actions class="flex justify-between gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" @click="open = false"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <span x-text="mode === 'edit' ? 'Update Room' : 'Create Room'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
    </div>

</x-app-layout>