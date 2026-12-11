<x-app-layout>
    <x-slot name="title">Visitor Log</x-slot>

    <div x-data="{
        modal: false, mode: 'create', id: null,
        form: { name: '', phone: '', purpose_id: '' },
        purposeModal: false,
        purposeName: '',
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { name: '', phone: '', purpose_id: '' }; this.modalKey++; this.modal = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ name: '', phone: '', purpose_id: '' }, data); this.modalKey++; this.modal = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Visitor Log</h1>
                <p class="mt-1 text-sm text-gray-500">Track and manage visitors</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @access('enquiries.index')
                <a href="{{ route('enquiries.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Enquiries</a>
                @endaccess
                @access('complaints.index')
                <a href="{{ route('complaints.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Complaints</a>
                @endaccess
                @access('visitors.store')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Log Visitor
                    </button>
                @endaccess
                @access('visitors.purposes.store')
                    <button type="button" @click="purposeModal = true"
                            class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">
                        Add Purpose
                    </button>
                @endaccess
            </div>
        </header>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-[15px]">
                <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                    <tr>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Visitor</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Purpose</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Check In</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Check Out</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Active</th>
                        <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($visitors as $v)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-900">{{ $v->name }}</p>
                            <p class="text-xs text-gray-400">{{ $v->phone }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $v->purpose?->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $v->check_in->format('d M H:i') }}</td>
                        <td class="px-5 py-3 text-gray-500">
                            {{ $v->check_out?->format('d M H:i') ?? '<span class="text-green-600 text-xs">Still Inside</span>' }}
                        </td>
                        <td class="px-5 py-3 text-center"><x-record-status-switch :record="$v" hide-label /></td>
                        <td class="row-action-cell px-5 py-3 text-right">
                            <div class="row-actions flex justify-end gap-1">
                                @if(!$v->check_out)
                                @access('visitors.checkout')
                                <form method="POST" action="{{ route('visitors.checkout', $v) }}">@csrf @method('PATCH')
                                    <x-row-action icon="end" label="Check Out" show-label type="submit" />
                                </form>
                                @endaccess
                                @endif
                                @access('visitors.update')
                                <x-row-action icon="edit" label="Edit Visitor" x-on:click="openEdit('{{ $v->id }}', {{ \Illuminate\Support\Js::from($v->only(['name','phone','purpose_id'])) }})" />
                                @endaccess
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No visitors today.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($visitors->hasPages())
            <div class="bg-gray-50 px-5 py-4 border-t border-gray-100 text-sm font-medium text-gray-700">{{ $visitors->links() }}</div>
            @endif
        </div>

        {{-- Log Visitor Modal --}}
        @access('visitors.store')
        <div x-cloak x-show="modal" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Visitor' : 'Log Visitor'"></h2>
                    <button type="button" @click="modal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form :action="mode === 'edit' ? '{{ url('/visitors') }}/' + id : '{{ route('visitors.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-4 py-3 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="form.name" required maxlength="255" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="text" name="phone" x-model="form.phone" maxlength="30" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Purpose</label>
                            <select name="purpose_id" x-model="form.purpose_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">— Select —</option>
                                @foreach($purposes as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="modal = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Log Visitor'">Log Visitor</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess

        {{-- Add Purpose Modal --}}
        @access('visitors.purposes.store')
        <div x-cloak x-show="purposeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="purposeModal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900">Add Purpose</h2>
                    <button type="button" @click="purposeModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('visitors.purposes.store') }}" class="flex gap-2 px-4 py-3">
                    @csrf
                    <input type="text" name="name" required placeholder="e.g. Meeting, Interview" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Add</button>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>