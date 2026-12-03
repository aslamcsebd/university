<label class="block text-sm text-gray-700">Plate number<input name="plate_no" data-modal-unique-field maxlength="30" required value="{{ $submitted ? old('plate_no') : ($vehicleRecord->plate_no ?? '') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
<label class="block text-sm text-gray-700">Type
    <select name="type" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
        @foreach(['bus' => 'Bus', 'van' => 'Van', 'car' => 'Car'] as $type => $label)
            <option value="{{ $type }}" @selected(($submitted ? old('type') : ($vehicleRecord->type ?? 'bus')) === $type)>{{ $label }}</option>
        @endforeach
    </select>
</label>
<label class="block text-sm text-gray-700">Capacity<input name="capacity" type="number" min="1" required value="{{ $submitted ? old('capacity') : ($vehicleRecord->capacity ?? '') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
<label class="block text-sm text-gray-700">Model<input name="model" maxlength="100" value="{{ $submitted ? old('model') : ($vehicleRecord->model ?? '') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
<label class="block text-sm text-gray-700">Year<input name="year" type="number" min="1990" max="{{ date('Y') }}" value="{{ $submitted ? old('year') : ($vehicleRecord->year ?? '') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
