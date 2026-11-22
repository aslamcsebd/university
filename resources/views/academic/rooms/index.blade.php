<x-app-layout>
    <x-slot name="title">Rooms</x-slot>
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Rooms & Classrooms</h1><p class="text-sm text-gray-500 mt-1">Manage all rooms across buildings</p></div>
        @access('rooms.create')
        <button onclick="document.getElementById('createRoomModal').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Room
        </button>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search rooms..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <select name="building" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Buildings</option>
                @foreach($buildings as $b)<option value="{{ $b->id }}" {{ request('building') == $b->id ? 'selected' : '' }}>{{ $b->name }} ({{ $b->campus?->name }})</option>@endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">Filter</button>
            @if(request()->hasAny(['search','building']))@access('rooms.index')
<a href="{{ route('rooms.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm">Clear</a>
        @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">#</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Room</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Building / Campus</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Type</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Floor</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Capacity</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Proj</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">AC</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                    <th class="text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rooms as $i => $room)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-400">{{ $rooms->firstItem() + $i }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $room->name }}</td>
                    <td class="px-5 py-3 text-gray-500"><p>{{ $room->building?->name }}</p><p class="text-xs text-gray-400">{{ $room->building?->campus?->name }}</p></td>
                    <td class="px-5 py-3 text-gray-500">{{ $room->roomType?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $room->floor }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $room->capacity }}</td>
                    <td class="px-5 py-3">{{ $room->has_projector ? '✓' : '—' }}</td>
                    <td class="px-5 py-3">{{ $room->has_ac ? '✓' : '—' }}</td>
                    <td class="px-5 py-3"><x-record-status-switch :record="$room" /></td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            @access('rooms.edit')
                            <a href="{{ route('rooms.edit', $room) }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            @endaccess
                            @access('rooms.destroy')
                            <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Delete this room?')">@csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="px-5 py-12 text-center text-gray-400">No rooms yet. @access('rooms.create')
<button onclick="document.getElementById('createRoomModal').classList.remove('hidden')" class="text-blue-600">Add one →</button>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($rooms->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $rooms->links() }}</div>@endif
    </div>

    {{-- Create Room Modal --}}
    @access('rooms.create')
    <div id="createRoomModal" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" onclick="document.getElementById('createRoomModal').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-lg">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-base font-semibold text-gray-900">Add Room</h2>
                <button type="button" onclick="document.getElementById('createRoomModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            @access('rooms.store')
            <form method="POST" action="{{ route('rooms.store') }}">
                @csrf
                <div class="px-6 py-4 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Building <span class="text-red-500">*</span></label>
                            <select name="building_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('building_id') border-red-400 @enderror">
                                <option value="">— Select Building —</option>
                                @foreach($buildings as $b)<option value="{{ $b->id }}" {{ old('building_id') == $b->id ? 'selected' : '' }}>{{ $b->name }} ({{ $b->campus?->name }})</option>@endforeach
                            </select>
                            @error('building_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Room Type</label>
                            <select name="room_type_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">— Select Type —</option>
                                @foreach($roomTypes as $rt)<option value="{{ $rt->id }}" {{ old('room_type_id') == $rt->id ? 'selected' : '' }}>{{ $rt->name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Room Name / Number <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. 101, Lab-A"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 @enderror">
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Floor</label>
                            <input type="number" name="floor" value="{{ old('floor', 1) }}" min="0"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Capacity <span class="text-red-500">*</span></label>
                            <input type="number" name="capacity" value="{{ old('capacity', 30) }}" required min="1"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="flex flex-col gap-2 justify-end">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="has_projector" id="has_projector" value="1" {{ old('has_projector') ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                                <label for="has_projector" class="text-sm text-gray-700">Has Projector</label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="has_ac" id="has_ac" value="1" {{ old('has_ac') ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                                <label for="has_ac" class="text-sm text-gray-700">Has AC</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('createRoomModal').classList.add('hidden')"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Create Room</button>
                </div>
            </form>
            @endaccess
        </div>
    </div>
    @endaccess

</x-app-layout>
