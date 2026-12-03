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
            @access('hostel.allocations')
                <a href="{{ route('hostel.allocations') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">
                    <x-sidebar-icon name="clipboard-list" aria-hidden="true" />
                    Allocations
                </a>
            @endaccess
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
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h2 id="hostel-list-heading" class="text-base font-bold text-gray-900">Hostels</h2>
                    @access('hostel.store')
                        <button type="button" @click="openCreate()"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Hostel
                        </button>
                    @endaccess
                </div>
                <div class="grid items-start gap-4 lg:grid-cols-2 xl:grid-cols-3">
                    @forelse($hostels as $hostel)
                        <article class="bg-white rounded-xl border border-gray-200 p-5">
                            <div class="flex items-start gap-3 mb-3">
                                <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-700" aria-hidden="true">
                                    <x-sidebar-icon name="office-building" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-bold text-gray-900">{{ $hostel->name }}</h3>
                                    <p class="mt-1 text-xs text-gray-500">{{ $hostel->campus?->name ?? 'No campus' }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">{{ ucfirst($hostel->type) }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 border-t border-gray-100 pt-3">
                                <span class="text-xs font-semibold tabular-nums text-gray-500">{{ number_format($hostel->rooms_count) }} {{ Str::plural('room', $hostel->rooms_count) }}</span>
                                <div class="row-actions flex-wrap">
                                    <x-record-status-switch :record="$hostel" />
                                    @access('hostel.rooms')
                                        <x-row-action icon="view" label="Manage Rooms" show-label href="{{ route('hostel.rooms', $hostel) }}" />
                                    @endaccess
                                    @access('hostel.update')
                                        <x-row-action icon="edit" label="Edit Hostel" x-on:click="openEdit('{{ $hostel->id }}', {{ \Illuminate\Support\Js::from($hostel->only(['name','type','campus_id','warden_id'])) }})" />
                                    @endaccess
                                    @include('facilities.delete-record', ['destroyRoute' => 'hostel.destroy', 'parameters' => $hostel, 'confirmation' => 'Delete this hostel?'])
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="bg-white rounded-xl border border-gray-200 px-5 py-10 text-center text-sm text-gray-400 lg:col-span-2 xl:col-span-3">No hostels yet.</div>
                    @endforelse
                </div>
                @if($hostels->hasPages())
                    <div class="mt-4">{{ $hostels->links() }}</div>
                @endif
            </section>
        @else
            <section aria-labelledby="room-types-heading">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h2 id="room-types-heading" class="text-base font-bold text-gray-900">Room Types</h2>
                    @access('hostel.room-types.store')
                        <button type="button" @click="openTypeCreate()"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Room Type
                        </button>
                    @endaccess
                </div>
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <table class="w-full text-[15px]">
                        <thead class="bg-blue-50 border-b border-blue-100"><tr>
                            <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Name</th>
                            <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Beds</th>
                            <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Active</th>
                            <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900">Actions</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($roomTypes as $type)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-3 font-medium text-gray-900">{{ $type->name }}</td>
                                    <td class="px-5 py-3 text-center text-gray-600">{{ $type->capacity }}</td>
                                    <td class="px-5 py-3"><x-record-status-switch :record="$type" hide-label /></td>
                                    <td class="row-action-cell px-5 py-3 text-right">
                                        @access('hostel.room-types.update')
                                            <x-row-action icon="edit" label="Edit Type" x-on:click="openTypeEdit('{{ $type->id }}', {{ \Illuminate\Support\Js::from($type->only(['name','capacity'])) }})" />
                                        @endaccess
                                        @include('facilities.delete-record', ['destroyRoute' => 'hostel.room-types.destroy', 'parameters' => $type, 'confirmation' => 'Delete this room type?'])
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
                <div class="flex items-center justify-between px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Hostel' : 'Add Hostel'"></h2>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form :action="mode === 'edit' ? '{{ url('/hostel') }}/' + id : '{{ route('hostel.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-6 py-4 space-y-4">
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
                    <div class="flex justify-between gap-3 px-6 py-4 border-t border-gray-100">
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
                <div class="flex items-center justify-between px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900" x-text="typeMode === 'edit' ? 'Edit Room Type' : 'Add Room Type'"></h2>
                    <button type="button" @click="typeOpen = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form :action="typeMode === 'edit' ? '{{ url('/hostel/room-types') }}/' + typeId : '{{ route('hostel.room-types.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="typeMode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-6 py-4 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="typeForm.name" required maxlength="100" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Beds <span class="text-red-500">*</span></label>
                            <input type="number" name="capacity" x-model="typeForm.capacity" required min="1" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-6 py-4 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="typeOpen = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="typeMode === 'edit' ? 'Update' : 'Add Room Type'">Add Room Type</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>