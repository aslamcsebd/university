@php
    $editing = isset($hostelRecord);
    $submitted = old('form_key') === ($editing ? $hostelRecord->id : 'hostel-add');
@endphp
<form method="POST" action="{{ $editing ? route('hostel.update', $hostelRecord) : route('hostel.store') }}" class="space-y-3">
    @csrf
    @if($editing) @method('PUT') @endif
    <input type="hidden" name="form_key" value="{{ $hostelRecord->id ?? 'hostel-add' }}">
    <label class="block text-sm text-gray-700">Name<input name="name" required maxlength="255" value="{{ $submitted ? old('name') : ($hostelRecord->name ?? '') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
    <label class="block text-sm text-gray-700">Type
        <select name="type" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
            @foreach(['mixed' => 'Mixed', 'male' => 'Male', 'female' => 'Female'] as $type => $label)
                <option value="{{ $type }}" @selected(($submitted ? old('type') : ($hostelRecord->type ?? 'mixed')) === $type)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm text-gray-700">Campus
        <select name="campus_id" class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
            <option value="">No campus</option>
            @foreach($campuses as $campus)
                <option value="{{ $campus->id }}" @selected(($submitted ? old('campus_id') : ($hostelRecord->campus_id ?? null)) === $campus->id)>{{ $campus->name }}</option>
            @endforeach
        </select>
    </label>
    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">{{ $editing ? 'Save Hostel' : 'Add Hostel' }}</button>
</form>
