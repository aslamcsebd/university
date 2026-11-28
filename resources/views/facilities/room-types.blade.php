<x-app-layout>
    <x-slot name="title">Room Types</x-slot>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Room Types</h1>
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Name</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Capacity</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Description</th>
                        <th class="px-4 py-3 text-center font-medium text-gray-600">Rooms</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Active</th><th class="row-action-heading px-4 py-3 text-right font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($types as $type)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $type->name }}</td>
                        <td class="px-4 py-3 text-center font-bold text-indigo-600">{{ $type->capacity }}</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $type->description ?? '—' }}</td>
                        <td class="px-4 py-3 text-center font-bold text-gray-700">{{ $type->rooms_count }}</td>
                        <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$type" /></td><td class="row-action-cell px-4 py-3 text-right">
                            <div class="row-actions">
                                <x-row-action icon="edit" label="Edit room type"
                                    data-record-id="{{ $type->id }}" data-record-name="{{ $type->name }}"
                                    data-record-capacity="{{ $type->capacity }}" data-record-description="{{ $type->description }}"
                                    onclick="openEdit(this.dataset.recordId, this.dataset.recordName, this.dataset.recordCapacity, this.dataset.recordDescription)" />
                                <form method="POST" action="{{ route('hostel-room-types.destroy', $type) }}" data-confirm="Delete?">
                                    @csrf @method('DELETE')
                                    <x-row-action icon="delete" label="Delete" type="submit" />
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">No room types yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @if($types->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $types->links() }}</div>@endif
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-900 mb-4" id="form-title">Add Room Type</h3>
            <form method="POST" id="rt-form" action="{{ route('hostel-room-types.store') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Name *</label>
                    <input type="text" name="name" id="rt-name" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Capacity *</label>
                    <input type="number" name="capacity" id="rt-capacity" min="1" value="1" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" id="rt-desc" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Save</button>
                    <button type="button" onclick="resetForm()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Reset</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openEdit(id, name, cap, desc) {
            document.getElementById('form-title').textContent = 'Edit Room Type';
            document.getElementById('rt-form').action = '/hostel-room-types/' + id;
            document.getElementById('form-method').value = 'PUT';
            document.getElementById('rt-name').value = name;
            document.getElementById('rt-capacity').value = cap;
            document.getElementById('rt-desc').value = desc;
        }
        function resetForm() {
            document.getElementById('form-title').textContent = 'Add Room Type';
            document.getElementById('rt-form').action = '{{ route('hostel-room-types.store') }}';
            document.getElementById('form-method').value = 'POST';
            document.getElementById('rt-name').value = '';
            document.getElementById('rt-capacity').value = 1;
            document.getElementById('rt-desc').value = '';
        }
    </script>
    @endpush
</x-app-layout>
