<x-app-layout>
    <x-slot name="title">Suppliers</x-slot>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
        @access('inventory.index')
        <a href="{{ route('inventory.index') }}" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
        @endaccess
        <h1 class="text-2xl font-bold text-gray-900">Suppliers</h1>
        </div>
        @access('suppliers.create')
            <a data-record-form-dialog="Add supplier" href="{{ route('suppliers.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Add Supplier</a>
        @endaccess
    </div>
    @php($canEdit = \App\Support\PermissionCatalog::canVisit(auth()->user(), 'suppliers.edit'))
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
        <table class="w-full text-sm">
            <thead class="border-b border-gray-200 bg-gray-50">
                <tr>
                    @foreach (['Supplier', 'Contact', 'Phone', 'Stocks', 'Active'] as $heading)
                        <th scope="col" class="px-5 py-3 text-left font-medium text-gray-600">{{ $heading }}</th>
                    @endforeach
                    @if ($canEdit)
                        <th scope="col" class="row-action-heading px-5 py-3 text-right font-medium text-gray-600">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($suppliers as $supplier)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $supplier->name }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $supplier->contact_person ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $supplier->phone ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $supplier->stocks_count }}</td>
                        <td class="whitespace-nowrap px-5 py-3"><x-record-status-switch :record="$supplier" /></td>
                        @if ($canEdit)
                            <td class="row-action-cell px-5 py-3 text-right">
                                <x-row-action icon="edit" label="Edit supplier" :href="route('suppliers.edit', $supplier)" data-record-form-dialog="Edit supplier" />
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $canEdit ? 6 : 5 }}" class="px-5 py-10 text-center text-gray-400">No suppliers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if ($suppliers->hasPages())
            <div class="border-t px-5 py-4">{{ $suppliers->links() }}</div>
        @endif
    </div>
</x-app-layout>
