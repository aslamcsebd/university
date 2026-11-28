@php
    $editing = isset($roomRecord);
    $submitted = old('form_key') === ($editing ? $roomRecord->id : 'room-add');
@endphp
<form method="POST" action="{{ $editing ? route('hostel.rooms.update', [$hostel, $roomRecord]) : route('hostel.rooms.store', $hostel) }}"
      class="mt-3 grid items-end gap-4 rounded-xl border border-gray-200 bg-white p-4 text-left {{ $editing ? 'grid-cols-2' : 'lg:grid-cols-5' }}">
    @csrf
    @if($editing) @method('PUT') @endif
    <input type="hidden" name="form_key" value="{{ $roomRecord->id ?? 'room-add' }}">
    <label class="text-sm text-gray-700">Room number<input type="text" name="room_number" value="{{ $submitted ? old('room_number') : ($roomRecord->room_number ?? '') }}" required maxlength="50" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
    <label class="text-sm text-gray-700">Room type<select name="room_type_id" class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
        <option value="">Choose a type (optional)</option>
        @foreach($roomTypes as $type)
            <option value="{{ $type->id }}" @selected(($submitted ? old('room_type_id') : ($roomRecord->room_type_id ?? null)) === $type->id)>{{ $type->name }}</option>
        @endforeach
    </select></label>
    <label class="text-sm text-gray-700">Floor<input type="number" name="floor" value="{{ $submitted ? old('floor') : ($roomRecord->floor ?? 1) }}" required min="0" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
    <label class="text-sm text-gray-700">Capacity<input type="number" name="capacity" value="{{ $submitted ? old('capacity') : ($roomRecord->capacity ?? 1) }}" required min="1" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
    <button type="submit" class="justify-self-start rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Save Room</button>
</form>
