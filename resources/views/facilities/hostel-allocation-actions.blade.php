@if($record->status === 'active')
    @access('hostel.vacate')
        <form method="POST" action="{{ route('hostel.vacate', $record) }}" data-confirm="Vacate this allocation and release the bed?">
            @csrf
            @method('PATCH')
            <button type="submit" class="rounded-lg bg-red-100 px-3 py-1 text-xs font-medium text-red-700 hover:bg-red-200">Vacate</button>
        </form>
    @endaccess
@endif
