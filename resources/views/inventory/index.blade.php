<x-app-layout>
    <x-slot name="title">Inventory</x-slot>
    <div x-data="{ modal: null }">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div><h1 class="text-2xl font-bold text-gray-900">Inventory</h1><p class="text-sm text-gray-500 mt-1">{{ $lowStock }} item(s) low on stock</p></div>
            <div class="flex flex-wrap gap-2">
                @access('inventory.issue')
                <button type="button" @click="modal = 'issue'" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Issue Stock
                </button>
                @endaccess
                @access('inventory.items.store')
                <button type="button" @click="modal = 'item'" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Item
                </button>
                @endaccess
                @access('inventory.categories.store')
                <button type="button" @click="modal = 'taxonomy'" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Category / Store
                </button>
                @endaccess
                @access('suppliers.index')
                <a href="{{ route('suppliers.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Suppliers</a>
                @endaccess
            </div>
        </div>

        <nav class="mb-4 flex gap-1 border-b border-gray-200">
            <a href="{{ route('inventory.index', ['tab' => 'items']) }}" class="-mb-px border-b-2 px-4 py-2 text-sm font-medium {{ $tab === 'items' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">Items @if($tab === 'items')<span class="ml-1 text-xs">({{ number_format($items->total()) }})</span>@endif</a>
            <a href="{{ route('inventory.index', ['tab' => 'issues']) }}" class="-mb-px border-b-2 px-4 py-2 text-sm font-medium {{ $tab === 'issues' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">Issue History @if($tab === 'issues')<span class="ml-1 text-xs">({{ number_format($issues->total()) }})</span>@endif</a>
        </nav>

        @if($tab === 'items')
        <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
            <form method="GET" class="flex gap-3">
                <input type="hidden" name="tab" value="items">
                <x-filter-search name="search" value="label" placeholder="Search items..." :options="$allItems->map(fn($i)=>['id'=>$i->id,'name'=>$i->name])" :selected="request('search')" />
                <x-filter-search name="category" placeholder="Search category..." :options="$categories->map(fn($c)=>['id'=>$c->id,'name'=>$c->name])" :selected="request('category')" />
                @if(request('search') || request('category'))@access('inventory.index')
<a href="{{ route('inventory.index', ['tab' => 'items']) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
        @endaccess
@endif
                <x-search-button />
            </form>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-[15px]">
                <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700"><tr><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Item</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Category</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Store</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Qty</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Unit</th><th class="text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Stock In</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Active</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($items as $item)
                    <tr class="hover:bg-gray-50 {{ $item->isLowStock() ? 'bg-red-50' : '' }}">
                        <td class="px-5 py-3"><p class="font-medium text-gray-900">{{ $item->name }}</p>@if($item->isLowStock())<span class="text-xs text-red-600">⚠ Low Stock</span>@endif</td>
                        <td class="px-5 py-3 text-gray-500">{{ $item->category?->name }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $item->store?->name }}</td>
                        <td class="px-5 py-3 font-semibold {{ $item->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">{{ $item->quantity }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $item->unit }}</td>
                        <td class="row-action-cell px-5 py-3 text-right">
                            @access('inventory.stock-in')
                            <x-row-action icon="add" label="Stock In" show-label onclick="document.getElementById('stockin-{{ $item->id }}').classList.toggle('hidden')" />
                            <form id="stockin-{{ $item->id }}" method="POST" action="{{ route('inventory.stock-in') }}" class="hidden mt-2 flex gap-2">
                                @csrf
                                <input type="hidden" name="item_id" value="{{ $item->id }}">
                                <input type="number" name="quantity" required min="0.01" step="0.01" placeholder="Qty" class="w-20 border border-gray-300 rounded px-2 py-1 text-xs">
                                <input type="date" name="purchase_date" value="{{ now()->format('Y-m-d') }}" required class="border border-gray-300 rounded px-2 py-1 text-xs">
                                <button type="submit" class="px-2 py-1 bg-green-600 text-white rounded text-xs">Add</button>
                            </form>
                            @endaccess
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$item" /></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400">No items yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($items->hasPages())<div class="px-5 py-4 border-t">{{ $items->links() }}</div>@endif
        </div>
        @else
        <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
            <form method="GET" class="flex gap-3">
                <input type="hidden" name="tab" value="issues">
                <x-filter-search name="item" value="label" placeholder="Search item..." :options="$issueItems->map(fn($i)=>['id'=>$i->id,'name'=>$i->name])" :selected="request('item')" />
                @if(request('item'))@access('inventory.index')
<a href="{{ route('inventory.index', ['tab' => 'issues']) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
        @endaccess
@endif
                <x-search-button />
            </form>
        </div>
        <section>
            <x-record-list :records="$issues" :columns="['Item' => 'item.name', 'Quantity' => 'quantity', 'Recipient type' => 'issued_to_type', 'Purpose' => 'purpose', 'Issued' => 'issued_at', 'Expected return' => 'expected_return_date']" empty="No stock has been issued." />
        </section>
        @endif

        {{-- Add Item Modal --}}
        @access('inventory.items.store')
        <div x-show="modal === 'item'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = null"></div>
            <div class="relative w-full max-w-lg rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Add Item</h2>
                    <button type="button" @click="modal = null" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form x-modal-form="modal === 'item'" data-modal-reset method="POST" action="{{ route('inventory.items.store') }}" class="space-y-3 px-6 py-4">
                    @csrf
                    <div><label class="block text-xs font-medium text-gray-700 mb-1">Category *</label>
                        <select name="category_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">— Select —</option>
                            @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-xs font-medium text-gray-700 mb-1">Store *</label>
                        <select name="store_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">— Select —</option>
                            @foreach($stores as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-xs font-medium text-gray-700 mb-1">Item Name *</label><input type="text" name="name" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                    <div class="grid grid-cols-2 gap-2">
                        <div><label class="block text-xs font-medium text-gray-700 mb-1">Unit *</label><input type="text" name="unit" required placeholder="pcs, kg, ltr" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        <div><label class="block text-xs font-medium text-gray-700 mb-1">Min Threshold</label><input type="number" name="min_threshold" value="5" min="0" step="0.01" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                    </div>
                    <input type="hidden" name="is_consumable" value="0">
                    <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" name="is_consumable" value="1" checked class="rounded border-gray-300 text-blue-600">Consumable</label>
                    <div data-modal-actions class="flex justify-end gap-2 border-t border-gray-100 pt-3">
                        <button type="button" @click="modal = null" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Add Item</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess

        {{-- Category / Store Modal --}}
        @access('inventory.categories.store')
        <div x-show="modal === 'taxonomy'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = null"></div>
            <div class="relative w-full max-w-md rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Add Category / Store</h2>
                    <button type="button" @click="modal = null" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="space-y-4 px-6 py-4">
                    <form x-modal-form="modal === 'taxonomy'" data-modal-reset data-modal-unique="{{ route('modal-uniqueness', ['form' => 'item-categories']) }}" method="POST" action="{{ route('inventory.categories.store') }}" class="flex gap-2">
                        @csrf<input type="text" name="name" data-modal-unique-field required placeholder="Category name" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm">+Category</button>
                    </form>
                    <form x-modal-form="modal === 'taxonomy'" data-modal-reset data-modal-unique="{{ route('modal-uniqueness', ['form' => 'stores']) }}" method="POST" action="{{ route('inventory.stores.store') }}" class="flex gap-2">
                        @csrf<input type="text" name="name" data-modal-unique-field required placeholder="Store name" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><button type="submit" class="px-3 py-2 bg-green-600 text-white rounded-lg text-sm">+Store</button>
                    </form>
                    <div class="flex justify-end border-t border-gray-100 pt-3">
                        <button type="button" @click="modal = null" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Close</button>
                    </div>
                </div>
            </div>
        </div>
        @endaccess

        {{-- Issue Stock Modal --}}
        @access('inventory.issue')
        <div x-show="modal === 'issue'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = null"></div>
            <div class="relative w-full max-w-2xl rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Issue Stock</h2>
                    <button type="button" @click="modal = null" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form x-modal-form="modal === 'issue'" data-modal-reset method="POST" action="{{ route('inventory.issue') }}" class="grid grid-cols-1 items-end gap-4 px-6 py-4 lg:grid-cols-2">
                    @csrf
                    <label class="text-sm text-gray-700">Item
                        <select name="item_id" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                            <option value="">Choose an item in stock</option>
                            @foreach($issuableItems as $item)<option value="{{ $item->id }}" @selected(old('item_id') === $item->id)>{{ $item->name }} ({{ $item->quantity }} {{ $item->unit }} available)</option>@endforeach
                        </select>
                    </label>
                    <label class="text-sm text-gray-700">Recipient
                        <select name="recipient" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                            <option value="">Choose a recipient</option>
                            @foreach($recipients as $type => $people)
                                <optgroup label="{{ ucfirst($type) }}">
                                    @foreach($people as $id => $name)<option value="{{ $type }}:{{ $id }}" @selected(old('recipient') === $type.':'.$id)>{{ $name }}</option>@endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm text-gray-700">Quantity<input type="number" name="quantity" min="0.01" step="0.01" data-modal-default="" value="{{ old('quantity') }}" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
                    <label class="text-sm text-gray-700">Expected return date<input type="date" name="expected_return_date" data-modal-default="" value="{{ old('expected_return_date') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
                    <label class="text-sm text-gray-700">Purpose<input type="text" name="purpose" data-modal-default="" value="{{ old('purpose') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
                    <div data-modal-actions class="flex justify-end gap-2 border-t border-gray-100 pt-3 lg:col-span-2">
                        <button type="button" @click="modal = null" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Issue Item</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>
