<label class="block text-sm text-gray-700">Route name<input name="name" maxlength="255" required value="{{ $submitted ? old('name') : ($routeRecord->name ?? '') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
<label class="block text-sm text-gray-700">Vehicle
    <select name="vehicle_id" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
        <option value="">Choose a vehicle</option>
        @foreach($vehicles as $optionVehicle)
            <option value="{{ $optionVehicle->id }}" @selected(($submitted ? old('vehicle_id') : ($routeRecord->vehicle_id ?? null)) === $optionVehicle->id)>{{ $optionVehicle->plate_no }}</option>
        @endforeach
    </select>
</label>
<label class="block text-sm text-gray-700">From<input name="from_location" maxlength="255" value="{{ $submitted ? old('from_location') : ($routeRecord->from_location ?? '') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
<label class="block text-sm text-gray-700">To<input name="to_location" maxlength="255" value="{{ $submitted ? old('to_location') : ($routeRecord->to_location ?? '') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
<label class="block text-sm text-gray-700">Fare<input name="fare" type="number" min="0" step="0.01" value="{{ $submitted ? old('fare') : ($routeRecord->fare ?? '') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
