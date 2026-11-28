<div class="space-y-2">
    @access('hostel.rooms.update')
        <details @if(old('form_key') === $record->id) open @endif>
            <x-row-action as="summary" icon="edit" label="Edit Room" />
            @include('facilities.hostel-room-form', ['roomRecord' => $record])
        </details>
    @endaccess
    @include('facilities.delete-record', ['destroyRoute' => 'hostel.rooms.destroy', 'parameters' => [$hostel, $record], 'confirmation' => 'Delete this room?'])
</div>
