<x-app-layout>
    <x-slot name="title">Hostel Rooms</x-slot>
    <div x-data="{
        open: {{ $errors->any() ? 'true' : 'false' }}, mode: 'create', id: null,
        form: { room_number: '', room_type_id: '', floor: 1, capacity: 1 },
        openCreate() { this.mode = 'create'; this.id = null; this.form = { room_number: '', room_type_id: '', floor: 1, capacity: 1 }; this.open = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ room_number: '', room_type_id: '', floor: 1, capacity: 1 }, data); this.open = true; }
    }">
        <div class="flex items-center justify-between mb-6">
            <div><h1 class="text-2xl font-bold text-gray-900">Hostel Rooms · {{ $hostel->name }}</h1><p class="text-sm text-gray-500 mt-1">{{ number_format($rooms->total()) }} rooms</p></div>
            @access('hostel.rooms.store')
            <button type="button" @click="openCreate()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Room
            </button>
            @endaccess
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-[15px]">
                <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                    <tr>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Room</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Type</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Floor</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Capacity</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Occupants</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th>
                        <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($rooms as $room)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $room->room_number }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $room->roomType?->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $room->floor }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $room->capacity }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $room->current_occupants }}</td>
                        <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$room" hide-label /></td>
                        <td class="row-action-cell px-5 py-3 text-right">
                            <div class="row-actions">
                                @access('hostel.rooms.update')
                                <button type="button" class="row-action" title="Edit"
                                        @click="openEdit('{{ $room->id }}', {{ \Illuminate\Support\Js::from([
                                            'room_number' => $room->room_number,
                                            'room_type_id' => $room->room_type_id,
                                            'floor' => $room->floor,
                                            'capacity' => $room->capacity,
                                        ]) }})">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                @endaccess
                                @access('hostel.rooms.destroy')
                                <form method="POST" action="{{ route('hostel.rooms.destroy', [$hostel, $room]) }}" data-confirm="Delete this room?">@csrf @method('DELETE')
                                    <x-row-action icon="delete" label="Delete" type="submit" />
                                </form>
                                @endaccess
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400">No rooms yet. @access('hostel.rooms.store')
<button type="button" @click="openCreate()" class="text-blue-600">Add one →</button>
@endaccess</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($rooms->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $rooms->links() }}</div>@endif
        </div>

        {{-- Create / Edit Room Modal --}}
        @if(\App\Support\PermissionCatalog::canVisit(auth()->user(), 'hostel.rooms.update') || \App\Support\PermissionCatalog::canVisit(auth()->user(), 'hostel.rooms.store'))
        <div x-cloak :class="open ? '' : 'hidden'" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-lg">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Room' : 'Add Room'"></h2>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form x-modal-form="open" data-modal-unique="{{ route('modal-uniqueness', ['form' => 'hostel-rooms']) }}" :data-modal-record="id" data-modal-parent="{{ $hostel->id }}" :action="mode === 'edit' ? '{{ url('/hostel/'.$hostel->id.'/rooms') }}/' + id : '{{ route('hostel.rooms.store', $hostel) }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Room number <span class="text-red-500">*</span></label><input type="text" name="room_number" data-modal-unique-field x-model="form.room_number" required maxlength="50" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('room_number')<p data-modal-server-error="room_number" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                        <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Room type</label><select name="room_type_id" x-model="form.room_type_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">Choose a type (optional)</option>@foreach($roomTypes as $type)<option value="{{ $type->id }}">{{ $type->name }}</option>@endforeach</select></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Floor <span class="text-red-500">*</span></label><input type="number" name="floor" x-model="form.floor" required min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Capacity <span class="text-red-500">*</span></label><input type="number" name="capacity" x-model="form.capacity" required min="1" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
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