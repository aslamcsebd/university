<x-app-layout>
    <x-slot name="title">Enquiries</x-slot>

    <div x-data="{
        open: false, modalKey: 0,
        openCreate() { this.modalKey++; this.open = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Enquiries</h1>
                <p class="mt-1 text-sm text-gray-500">Manage front-desk enquiries and their sources.</p>
            </div>
            @access('enquiries.store')
                <button type="button" @click="openCreate()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Log Enquiry
                </button>
            @endaccess
        </header>

        <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
            <form method="GET" class="flex flex-wrap gap-3">
                <select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                @if(request('status'))@access('enquiries.index')
<a href="{{ route('enquiries.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
        @endaccess
@endif
            </form>
        </div>

        <section aria-labelledby="enquiries-heading">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-[15px]">
                    <thead class="bg-blue-50 border-b border-blue-100"><tr>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Enquirer</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Program</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Source</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Enquiry Status</th>
                        <th class="text-right px-5 py-3 text-base font-bold text-blue-900">Update</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Status</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($enquiries as $e)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3">
                                    <p class="font-medium text-gray-900">{{ $e->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $e->phone }}</p>
                                </td>
                                <td class="px-5 py-3 text-gray-500">{{ $e->program?->name ?? '—' }}</td>
                                <td class="px-5 py-3 text-gray-500">{{ $e->source?->name ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    @php $sc = ['new' => 'bg-blue-100 text-blue-700', 'in_progress' => 'bg-yellow-100 text-yellow-700', 'converted' => 'bg-green-100 text-green-700', 'closed' => 'bg-gray-100 text-gray-600']; @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs {{ $sc[$e->status] ?? '' }}">{{ ucfirst(str_replace('_', ' ', $e->status)) }}</span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    @access('enquiries.status')
                                    <form method="POST" action="{{ route('enquiries.status', $e) }}" class="flex gap-1 justify-end">@csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="border border-gray-200 rounded px-2 py-1 text-xs">
                                            <option value="new" {{ $e->status == 'new' ? 'selected' : '' }}>New</option>
                                            <option value="in_progress" {{ $e->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="converted" {{ $e->status == 'converted' ? 'selected' : '' }}>Converted</option>
                                            <option value="closed" {{ $e->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                        </select>
                                    </form>
                                    @endaccess
                                </td>
                                <td class="px-5 py-3 text-center"><x-record-status-switch :record="$e" hide-label /></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No enquiries.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($enquiries->hasPages())<div class="bg-blue-50 px-5 py-4 border-t border-blue-100 text-base font-semibold text-blue-900">{{ $enquiries->links() }}</div>@endif
            </div>
        </section>

        <div class="mt-5"><x-name-records title="Enquiry Sources" :records="$sources" store-route="enquiries.sources.store" /></div>

        {{-- Log Enquiry modal --}}
        @access('enquiries.store')
        <div x-cloak x-show="open" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-3 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Log Enquiry</h2>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form method="POST" action="{{ route('enquiries.store') }}" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required maxlength="255" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="text" name="phone" maxlength="30" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div><x-searchable-select id="program_id" name="program_id" label="Program Interest" :options="$programs->map(fn($p)=>['id'=>$p->id,'name'=>$p->name])" /></div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Source</label>
                        <select name="source_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">— Optional —</option>
                            @foreach($sources as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="open = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Log Enquiry</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>