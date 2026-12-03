@php
    $editing = $supplier->exists;
    $title = $editing ? 'Edit supplier' : 'Add supplier';
    $action = $editing ? 'suppliers.update' : 'inventory.suppliers.store';
@endphp

<x-app-layout>
    <x-slot name="title">{{ $title }}</x-slot>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">{{ $title }}</h1>
    @access($action)
        <form data-record-form data-modal-unique="{{ route('modal-uniqueness', ['form' => 'suppliers']) }}" data-modal-record="{{ $supplier->getKey() }}" method="POST" action="{{ route($action, $editing ? [$supplier] : []) }}" class="max-w-2xl space-y-4 rounded-xl border border-gray-200 bg-white p-5">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach (['name' => 'Company name', 'contact_person' => 'Contact person', 'phone' => 'Phone', 'email' => 'Email'] as $field => $label)
                    <div>
                        <x-input-label :for="'supplier-'.$field" :value="$label" />
                        <x-text-input :id="'supplier-'.$field" :name="$field" :type="$field === 'email' ? 'email' : 'text'"
                            :value="old($field, $supplier->{$field})" :required="$field === 'name'"
                            :data-modal-unique-field="$field === 'name' ? 'true' : null" class="mt-1 w-full" />
                        <x-input-error :messages="$errors->get($field)" class="mt-1" />
                    </div>
                @endforeach
            </div>
            <div>
                <x-input-label for="supplier-address" value="Address" />
                <textarea id="supplier-address" name="address" rows="3" class="mt-1 w-full rounded-md border-gray-300">{{ old('address', $supplier->address) }}</textarea>
                <x-input-error :messages="$errors->get('address')" class="mt-1" />
            </div>
            <div data-record-form-actions class="flex justify-end gap-3">
                @access('suppliers.index')
                    <a data-record-form-cancel href="{{ route('suppliers.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">Cancel</a>
                @endaccess
                <x-primary-button>{{ $editing ? 'Save changes' : 'Add supplier' }}</x-primary-button>
            </div>
        </form>
    @endaccess
</x-app-layout>
