@if($record->status === 'active')
    @access('hostel.vacate')
        <form method="POST" action="{{ route('hostel.vacate', $record) }}" data-confirm="Vacate this allocation and release the bed?">
            @csrf
            @method('PATCH')
            <x-row-action icon="end" label="Vacate" show-label danger type="submit" />
        </form>
    @endaccess
@endif
