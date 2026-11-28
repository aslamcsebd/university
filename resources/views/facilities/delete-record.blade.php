@access($destroyRoute)
    <form method="POST" action="{{ route($destroyRoute, $parameters) }}" data-confirm="{{ $confirmation }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
    </form>
@endaccess
