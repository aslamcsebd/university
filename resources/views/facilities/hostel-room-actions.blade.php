<div class="space-y-2">
    @access('hostel.rooms.update')
        <details @if(old('form_key') === $record->id) open @endif>
            <summary class="cursor-pointer text-sm font-medium text-blue-600">Edit Room</summary>
            @include('facilities.hostel-room-form', ['roomRecord' => $record])
        </details>
    @endaccess
    @include('facilities.delete-record', ['destroyRoute' => 'hostel.rooms.destroy', 'parameters' => [$hostel, $record], 'confirmation' => 'Delete this room?'])
</div>
