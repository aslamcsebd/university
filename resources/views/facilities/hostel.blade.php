<x-app-layout>
    <x-slot name="title">Hostel Management</x-slot>

    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { name: '', type: 'mixed', campus_id: '', warden_id: '' },
        typeOpen: false, typeMode: 'create', typeId: null,
        typeForm: { name: '', capacity: 1 },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { name: '', type: 'mixed', campus_id: '', warden_id: '' }; this.modalKey++; this.open = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ name: '', type: 'mixed', campus_id: '', warden_id: '' }, data); this.modalKey++; this.open = true; },
        openTypeCreate() { this.typeMode = 'create'; this.typeId = null; this.typeForm = { name: '', capacity: 1 }; this.typeOpen = true; },
        openTypeEdit(id, data) { this.typeMode = 'edit'; this.typeId = id; this.typeForm = Object.assign({ name: '', capacity: 1 }, data); this.typeOpen = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Hostel Management</h1>
                <p class="mt-1 text-sm text-gray-500">Manage residences, rooms and room types.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @access('hostel.store')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Hostel
                    </button>
                @endaccess
                @access('hostel.room-types.store')
                    <button type="button" @click="openTypeCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Room Type
                    </button>
                @endaccess
                @access('hostel.allocations')
                    <a href="{{ route('hostel.allocations') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">
                        <x-sidebar-icon name="clipboard-list" aria-hidden="true" />
                        Allocations
                    </a>
                @endaccess
            </div>
        </header>

        {{-- URL-driven tabs --}}
        <div class="mb-5 flex gap-1 border-b border-gray-200">
            <a href="{{ route('hostel.index', ['tab' => 'hostels']) }}"
               class="px-4 py-2 text-sm font-medium -mb-px border-b-2 {{ $tab === 'hostels' ? 'border-blue-600 text-blue-700' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                Hostels @if($tab === 'hostels')<span class="ml-1 text-xs">({{ number_format($hostels->total()) }})</span>@endif
            </a>
            @access('hostel.rooms')
                <a href="{{ route('hostel.index', ['tab' => 'room-types']) }}"
                   class="px-4 py-2 text-sm font-medium -mb-px border-b-2 {{ $tab === 'room-types' ? 'border-blue-600 text-blue-700' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                    Room Types @if($tab === 'room-types')<span class="ml-1 text-xs">({{ number_format($roomTypes->total()) }})</span>@endif
                </a>
            @endaccess
        </div>

        @if($tab === 'hostels')
            <section aria-labelledby="hostel-list-heading">
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <table class="w-full text-[15px]">
                        <thead class="bg-blue-50 border-b border-blue-100"><tr>
                            <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Name</th>
                            <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Campus</th>
                            <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Type</th>
                            <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Rooms</th>
                            <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Status</th>
                            <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900">Actions</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($hostels as $hostel)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-gray-900">{{ $hostel->name }}</p>
                                        @if($hostel->warden)
                                            <p class="text-xs text-gray-400">Warden: {{ $hostel->warden->first_name }} {{ $hostel->warden->last_name }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 text-gray-600">{{ $hostel->campus?->name ?? '—' }}</td>
                                    <td class="px-5 py-3 text-center">
                                        @php $tc=['mixed'=>'bg-blue-100 text-blue-700','male'=>'bg-green-100 text-green-700','female'=>'bg-pink-100 text-pink-700']; @endphp
                                        <span class="px-2 py-0.5 rounded-full text-xs {{ $tc[$hostel->type] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($hostel->type) }}</span>
                                    </td>
                                    <td class="px-5 py-3 text-center text-gray-500">{{ number_format($hostel->rooms_count) }}</td>
                                    <td class="px-5 py-3 text-center"><x-record-status-switch :record="$hostel" hide-label /></td>
                                    <td class="row-action-cell px-5 py-3 text-right">
                                        <div class="row-actions flex justify-end gap-1">
                                            @access('hostel.rooms')
                                                <x-row-action icon="view" label="Manage Rooms" show-label href="{{ route('hostel.rooms', $hostel) }}" />
                                            @endaccess
                                            @access('hostel.update')
                                                <x-row-action icon="edit" label="Edit Hostel" x-on:click="openEdit('{{ $hostel->id }}', {{ \Illuminate\Support\Js::from($hostel->only(['name','type','campus_id','warden_id'])) }})" />
                                            @endaccess
                                            @include('facilities.delete-record', ['destroyRoute' => 'hostel.destroy', 'parameters' => $hostel, 'confirmation' => 'Delete this hostel?'])
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No hostels yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if($hostels->hasPages())<div class="bg-blue-50 px-5 py-4 border-t border-blue-100 text-base font-semibold text-blue-900">{{ $hostels->links() }}</div>@endif
                </div>
            </section>
        @else
            <section aria-labelledby="room-types-heading">
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <table class="w-full text-[15px]">
                        <thead class="bg-blue-50 border-b border-blue-100"><tr>
                            <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Name</th>
                            <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Beds</th>
                            <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Status</th>
                            <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900">Actions</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($roomTypes as $type)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-3 font-medium text-gray-900">{{ $type->name }}</td>
                                    <td class="px-5 py-3 text-center">
                                        <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-2.5 py-0.5 text-xs font-medium">
                                            {{ $type->capacity }} bed{{ $type->capacity > 1 ? 's' : '' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-center"><x-record-status-switch :record="$type" hide-label /></td>
                                    <td class="row-action-cell px-5 py-3 text-right">
                                        <div class="row-actions flex justify-end gap-1">
                                            @access('hostel.room-types.update')
                                                <x-row-action icon="edit" label="Edit Type" x-on:click="openTypeEdit('{{ $type->id }}', {{ \Illuminate\Support\Js::from($type->only(['name','capacity'])) }})" />
                                            @endaccess
                                            @include('facilities.delete-record', ['destroyRoute' => 'hostel.room-types.destroy', 'parameters' => $type, 'confirmation' => 'Delete this room type?'])
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-10 text-center text-gray-400">No room types yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if($roomTypes->hasPages())<div class="bg-blue-50 px-5 py-4 border-t border-blue-100 text-base font-semibold text-blue-900">{{ $roomTypes->links() }}</div>@endif
                </div>
            </section>
        @endif

        {{-- Hostel modal (create/edit) --}}
        @access('hostel.store')
        <div x-cloak x-show="open" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3">
                    <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Hostel' : 'Add Hostel'"></h2>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form :action="mode === 'edit' ? '{{ url('/hostel') }}/' + id : '{{ route('hostel.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-4 py-3 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="form.name" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                                <select name="type" x-model="form.type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="mixed">Mixed</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Campus</label>
                                <select name="campus_id" x-model="form.campus_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">No campus</option>
                                    @foreach($campuses as $campus)<option value="{{ $campus->id }}">{{ $campus->name }}</option>@endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Warden</label>
                            <select name="warden_id" x-model="form.warden_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">None</option>
                                @foreach($wardens as $w)<option value="{{ $w->id }}">{{ $w->first_name }} {{ $w->last_name }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="open = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Add Hostel'">Add Hostel</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess

        {{-- Room type modal (create/edit) --}}
        @access('hostel.room-types.store')
        <div x-cloak x-show="typeOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="typeOpen = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3">
                    <h2 class="text-base font-semibold text-gray-900" x-text="typeMode === 'edit' ? 'Edit Room Type' : 'Add Room Type'"></h2>
                    <button type="button" @click="typeOpen = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form :action="typeMode === 'edit' ? '{{ url('/hostel/room-types') }}/' + typeId : '{{ route('hostel.room-types.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="typeMode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-4 py-3 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="typeForm.name" required maxlength="100" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Beds <span class="text-red-500">*</span></label>
                            <input type="number" name="capacity" x-model="typeForm.capacity" required min="1" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="typeOpen = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="typeMode === 'edit' ? 'Update' : 'Add Room Type'">Add Room Type</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>