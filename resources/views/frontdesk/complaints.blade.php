<x-app-layout>
    <x-slot name="title">Complaints</x-slot>

    <div x-data="{
        modal: false, mode: 'create', id: null,
        form: { complainant_name: '', phone: '', type_id: '', description: '' },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { complainant_name: '', phone: '', type_id: '', description: '' }; this.modalKey++; this.modal = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ complainant_name: '', phone: '', type_id: '', description: '' }, data); this.modalKey++; this.modal = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Complaints</h1>
                <p class="mt-1 text-sm text-gray-500">Manage and track complaints</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @access('complaints.store')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Log Complaint
                    </button>
                @endaccess
            </div>
        </header>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Complainant</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Type</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Description</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Active</th>
                        <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($complaints as $c)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-900">{{ $c->complainant_name }}</p>
                            <p class="text-xs text-gray-400">{{ $c->phone }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $c->type?->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-500 text-xs">{{ Str::limit($c->description, 60) }}</td>
                        <td class="px-5 py-3 text-center">
                            @php $sc=['open'=>'bg-red-100 text-red-700','in_progress'=>'bg-yellow-100 text-yellow-700','resolved'=>'bg-green-100 text-green-700','closed'=>'bg-gray-100 text-gray-600']; @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $sc[$c->status]??'' }}">{{ ucfirst(str_replace('_',' ',$c->status)) }}</span>
                        </td>
                        <td class="px-5 py-3 text-center"><x-record-status-switch :record="$c" hide-label /></td>
                        <td class="row-action-cell px-5 py-3 text-right">
                            <div class="row-actions flex justify-end gap-1">
                                @access('complaints.update')
                                <x-row-action icon="edit" label="Edit Complaint" x-on:click="openEdit('{{ $c->id }}', {{ \Illuminate\Support\Js::from($c->only(['complainant_name','phone','type_id','description'])) }})" />
                                @endaccess
                                @access('complaints.status')
                                <form method="POST" action="{{ route('complaints.status', $c) }}" class="flex gap-1 justify-end">@csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="border border-gray-200 rounded px-2 py-1 text-xs">
                                        <option value="open" {{ $c->status=='open'?'selected':'' }}>Open</option>
                                        <option value="in_progress" {{ $c->status=='in_progress'?'selected':'' }}>In Progress</option>
                                        <option value="resolved" {{ $c->status=='resolved'?'selected':'' }}>Resolved</option>
                                        <option value="closed" {{ $c->status=='closed'?'selected':'' }}>Closed</option>
                                    </select>
                                </form>
                                @endaccess
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No complaints.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($complaints->hasPages())
            <div class="bg-gray-50 px-5 py-4 border-t border-gray-100 text-sm font-medium text-gray-700">{{ $complaints->links() }}</div>
            @endif
        </div>

        {{-- Add/Edit Complaint Modal --}}
        @access('complaints.store')
        <div x-cloak x-show="modal" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Complaint' : 'Log Complaint'"></h2>
                    <button type="button" @click="modal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form :action="mode === 'edit' ? '{{ url('/complaints') }}/' + id : '{{ route('complaints.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-4 py-3 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="complainant_name" x-model="form.complainant_name" required maxlength="255" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="text" name="phone" x-model="form.phone" maxlength="30" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                            <select name="type_id" x-model="form.type_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">— Optional —</option>
                                @foreach($types as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description <span class="text-red-500">*</span></label>
                            <textarea name="description" x-model="form.description" required rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="modal = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Log Complaint'">Log Complaint</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>