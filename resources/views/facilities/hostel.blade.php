<x-app-layout>
    <x-slot name="title">Hostel Management</x-slot>
    <div class="mb-6 flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">Hostel Management</h1></div>
        <div class="flex gap-2">
            @access('hostel.allocations')
            <a href="{{ route('hostel.allocations') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Allocations</a>
            @endaccess
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse($hostels as $hostel)
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $hostel->name }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ ucfirst($hostel->type) }} · {{ $hostel->campus?->name ?? 'No campus' }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $hostel->type=='male'?'bg-blue-100 text-blue-700':($hostel->type=='female'?'bg-pink-100 text-pink-700':'bg-green-100 text-green-700') }}">{{ ucfirst($hostel->type) }}</span>
                </div>
                <x-stat-card :value="$hostel->rooms_count" label="Rooms" icon-name="office-building" :compact="true" class="mt-3" />
                <div class="mt-3"><x-record-status-switch :record="$hostel" /></div>
                @access('hostel.rooms')
                <a href="{{ route('hostel.rooms', $hostel) }}" class="mt-3 block text-xs text-blue-600 hover:underline">Manage Rooms →</a>
                @endaccess
                <div class="mt-3 space-y-2">
                    @access('hostel.update')
                        <details @if(old('form_key') === $hostel->id) open @endif>
                            <summary class="cursor-pointer text-sm font-medium text-blue-600">Edit Hostel</summary>
                            <div class="mt-3">@include('facilities.hostel-form', ['hostelRecord' => $hostel])</div>
                        </details>
                    @endaccess
                    @include('facilities.delete-record', ['destroyRoute' => 'hostel.destroy', 'parameters' => $hostel, 'confirmation' => 'Delete this hostel?'])
                </div>
            </div>
            @empty
            <div class="col-span-2 bg-white rounded-xl border border-gray-200 p-10 text-center text-gray-400">No hostels yet.</div>
            @endforelse
            @if($hostels->hasPages())<div class="mt-4">{{ $hostels->links() }}</div>@endif
        </div>
        <div class="space-y-5">
            @access('hostel.store')
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="font-semibold text-gray-900 mb-4">Add Hostel</h3>
                @include('facilities.hostel-form')
            </div>
            @endaccess
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="font-semibold text-gray-900 mb-3">Room Types</h3>
                @access('hostel.room-types.store')
                <form method="POST" action="{{ route('hostel.room-types.store') }}" class="flex gap-2 mb-3">
                    @csrf
                    <input type="text" name="name" required placeholder="e.g. Single, Double" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <input type="number" name="capacity" required min="1" placeholder="Cap" class="w-16 border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Add</button>
                </form>
                @endaccess
                @foreach($roomTypes as $type)
                    <div class="space-y-2 border-b border-gray-100 py-2">
                        <div class="flex items-center justify-between gap-2 text-sm text-gray-700"><span>{{ $type->name }} ({{ $type->capacity }} beds)</span><x-record-status-switch :record="$type" /></div>
                        @access('hostel.room-types.update')
                            <details @if(old('form_key') === $type->id) open @endif>
                                <summary class="cursor-pointer text-sm font-medium text-blue-600">Edit Type</summary>
                                <form method="POST" action="{{ route('hostel.room-types.update', $type) }}" class="mt-2 space-y-2">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="form_key" value="{{ $type->id }}">
                                    <label class="block text-sm text-gray-700">Name<input name="name" required maxlength="100" value="{{ old('form_key') === $type->id ? old('name') : $type->name }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
                                    <label class="block text-sm text-gray-700">Capacity<input name="capacity" type="number" required min="1" value="{{ old('form_key') === $type->id ? old('capacity') : $type->capacity }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
                                    <button type="submit" class="rounded-lg bg-blue-600 px-3 py-2 text-sm text-white">Save Type</button>
                                </form>
                            </details>
                        @endaccess
                        @include('facilities.delete-record', ['destroyRoute' => 'hostel.room-types.destroy', 'parameters' => $type, 'confirmation' => 'Delete this room type?'])
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
