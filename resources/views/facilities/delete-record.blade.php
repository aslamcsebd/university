@access($destroyRoute)
    <form method="POST" action="{{ route($destroyRoute, $parameters) }}" data-confirm="{{ $confirmation }}">
        @csrf
        @method('DELETE')
        <x-row-action icon="delete" label="Delete" type="submit" />
    </form>
@endaccess
