<x-app-layout>
    <x-slot name="title">Transport Management</x-slot>
    <div class="mb-6 flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">Transport Management</h1></div>
        @access('transport.allocations')
        <a href="{{ route('transport.allocations') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Allocations</a>
        @endaccess
    </div>
    <div x-data="{ modal: null }">
        <nav class="mb-4 flex gap-1 border-b border-gray-200">
            <a href="{{ route('transport.index', ['tab' => 'vehicles']) }}" class="-mb-px border-b-2 px-4 py-2 text-sm font-medium {{ $tab === 'vehicles' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">Vehicles</a>
            <a href="{{ route('transport.index', ['tab' => 'routes']) }}" class="-mb-px border-b-2 px-4 py-2 text-sm font-medium {{ $tab === 'routes' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">Routes</a>
        </nav>

        @if($tab === 'vehicles')
        {{-- Vehicles --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-semibold text-gray-900">Vehicles</h2>
                @access('transport.vehicles.store')
                <button type="button" @click="modal = 'vehicle'" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Vehicle
                </button>
                @endaccess
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b"><tr><th class="text-left px-5 py-2 font-medium text-gray-600">Plate No</th><th class="text-left px-5 py-2 font-medium text-gray-600">Type</th><th class="text-left px-5 py-2 font-medium text-gray-600">Capacity</th><th class="text-left px-5 py-2 font-medium text-gray-600">Routes</th><th class="text-left px-5 py-3 font-medium text-gray-600">Active</th><th class="text-right px-5 py-3 font-medium text-gray-600">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($vehicles as $v)
                    <tr><td class="px-5 py-2 font-mono font-medium text-gray-900">{{ $v->plate_no }}</td><td class="px-5 py-2 text-gray-500">{{ ucfirst($v->type) }}</td><td class="px-5 py-2 text-gray-700">{{ $v->capacity }}</td><td class="px-5 py-2 text-gray-500">{{ $v->routes_count }}</td><td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$v" /></td>
                        <td class="px-5 py-3 text-right">
                            <div class="row-actions">
                            @access('transport.vehicles.update')
                                <details @if(old('form_key') === $v->id) open @endif>
                                    <x-row-action as="summary" icon="edit" label="Edit Vehicle" />
                                    <form method="POST" action="{{ route('transport.vehicles.update', $v) }}" class="mt-2 grid min-w-44 gap-2 text-left">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="form_key" value="{{ $v->id }}">
                                        @include('facilities.transport-vehicle-fields', ['vehicleRecord' => $v, 'submitted' => old('form_key') === $v->id])
                                        <button type="submit" class="rounded-lg bg-blue-600 px-3 py-2 text-sm text-white">Save Vehicle</button>
                                    </form>
                                </details>
                            @endaccess
                            @include('facilities.delete-record', ['destroyRoute' => 'transport.vehicles.destroy', 'parameters' => $v, 'confirmation' => 'Delete this vehicle?'])
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-6 text-center text-gray-400">No vehicles.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @access('transport.vehicles.store')
        <div x-show="modal === 'vehicle'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = null"></div>
            <div class="relative w-full max-w-lg rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Add Vehicle</h2>
                    <button type="button" @click="modal = null" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form x-modal-form="modal === 'vehicle'" data-modal-reset data-modal-unique="{{ route('modal-uniqueness', ['form' => 'vehicles']) }}" method="POST" action="{{ route('transport.vehicles.store') }}" class="space-y-3 px-6 py-4">
                    @csrf
                    <input type="hidden" name="form_key" value="add-vehicle">
                    @include('facilities.transport-vehicle-fields', ['submitted' => false])
                    <div data-modal-actions class="flex justify-end gap-2 border-t border-gray-100 pt-3">
                        <button type="button" @click="modal = null" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Add Vehicle</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
        @endif

        @if($tab === 'routes')
        {{-- Routes --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-semibold text-gray-900">Routes</h2>
                @access('transport.routes.store')
                <button type="button" @click="modal = 'route'" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Route
                </button>
                @endaccess
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b"><tr><th class="text-left px-5 py-2 font-medium text-gray-600">Route</th><th class="text-left px-5 py-2 font-medium text-gray-600">Vehicle</th><th class="text-left px-5 py-2 font-medium text-gray-600">Fare</th><th class="text-left px-5 py-2 font-medium text-gray-600">Allocations</th><th class="text-left px-5 py-3 font-medium text-gray-600">Active</th><th class="text-right px-5 py-3 font-medium text-gray-600">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($routes as $r)
                    <tr><td class="px-5 py-2 font-medium text-gray-900">{{ $r->name }}</td><td class="px-5 py-2 text-gray-500">{{ $r->vehicle?->plate_no }}</td><td class="px-5 py-2 text-gray-700">{{ number_format($r->fare,2) }}</td><td class="px-5 py-2 text-gray-500">{{ $r->allocations_count }}</td><td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$r" /></td>
                        <td class="px-5 py-3 text-right">
                            <div class="row-actions">
                            @access('transport.routes.update')
                                <details @if(old('form_key') === $r->id) open @endif>
                                    <x-row-action as="summary" icon="edit" label="Edit Route" />
                                    <form method="POST" action="{{ route('transport.routes.update', $r) }}" class="mt-2 grid min-w-44 gap-2 text-left">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="form_key" value="{{ $r->id }}">
                                        @include('facilities.transport-route-fields', ['routeRecord' => $r, 'vehicles' => $vehicleOptions, 'submitted' => old('form_key') === $r->id])
                                        <button type="submit" class="rounded-lg bg-blue-600 px-3 py-2 text-sm text-white">Save Route</button>
                                    </form>
                                </details>
                            @endaccess
                            @include('facilities.delete-record', ['destroyRoute' => 'transport.routes.destroy', 'parameters' => $r, 'confirmation' => 'Delete this route?'])
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-6 text-center text-gray-400">No routes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <section class="mt-5 rounded-xl border border-gray-200 bg-white p-5">
            <h2 class="mb-4 font-semibold text-gray-900">Pickup Stops</h2>
            @forelse($routes as $route)
                <details class="border-t border-gray-200 py-3" @if(old('stop_route_id') === $route->id) open @endif>
                    <summary class="cursor-pointer text-sm font-medium text-gray-900">{{ $route->name }} ({{ $route->stops->count() }})</summary>
                    <ul class="my-3 space-y-2 text-sm text-gray-700">
                        @forelse($route->stops as $stop)
                            <li class="flex flex-wrap items-center gap-4">
                                <span>{{ $stop->name }} {{ $stop->pickup_time ? '· '.substr($stop->pickup_time, 0, 5) : '' }}</span>
                                <x-record-status-switch :record="$stop" />
                                @access('transport.stops.update')
                                    <details @if(old('form_key') === $stop->id) open @endif>
                                        <x-row-action as="summary" icon="edit" label="Edit Stop" />
                                        <form method="POST" action="{{ route('transport.stops.update', [$route, $stop]) }}" class="mt-2 flex flex-wrap items-end gap-2">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="stop_route_id" value="{{ $route->id }}">
                                            <input type="hidden" name="form_key" value="{{ $stop->id }}">
                                            <label class="text-sm text-gray-700">Name<input name="name" maxlength="255" required value="{{ old('form_key') === $stop->id ? old('name') : $stop->name }}" class="mt-1 block rounded-lg border-gray-300 text-sm"></label>
                                            <label class="text-sm text-gray-700">Pickup time<input name="pickup_time" type="time" value="{{ old('form_key') === $stop->id ? old('pickup_time') : substr($stop->pickup_time ?? '', 0, 5) }}" class="mt-1 block rounded-lg border-gray-300 text-sm"></label>
                                            <button type="submit" class="rounded-lg bg-blue-600 px-3 py-2 text-sm text-white">Save Stop</button>
                                        </form>
                                    </details>
                                @endaccess
                                @include('facilities.delete-record', ['destroyRoute' => 'transport.stops.destroy', 'parameters' => [$route, $stop], 'confirmation' => 'Delete this pickup stop?'])
                            </li>
                        @empty
                            <li>No pickup stops.</li>
                        @endforelse
                    </ul>
                    @access('transport.stops.store')
                        <form method="POST" action="{{ route('transport.stops.store', $route) }}" class="flex flex-wrap items-end gap-3">
                            @csrf
                            <input type="hidden" name="form_key" value="add-stop-{{ $route->id }}">
                            <input type="hidden" name="stop_route_id" value="{{ $route->id }}">
                            <label class="text-sm text-gray-700">Stop name<input type="text" name="name" value="{{ old('form_key') === 'add-stop-'.$route->id ? old('name') : '' }}" maxlength="255" required class="mt-1 block rounded-lg border-gray-300 text-sm"></label>
                            <label class="text-sm text-gray-700">Pickup time<input type="time" name="pickup_time" value="{{ old('form_key') === 'add-stop-'.$route->id ? old('pickup_time') : '' }}" class="mt-1 block rounded-lg border-gray-300 text-sm"></label>
                            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Add Pickup Stop</button>
                        </form>
                    @endaccess
                </details>
            @empty
                <p class="text-sm text-gray-600">Add a route to set up pickup stops.</p>
            @endforelse
        </section>

        @access('transport.routes.store')
        <div x-show="modal === 'route'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = null"></div>
            <div class="relative w-full max-w-lg rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Add Route</h2>
                    <button type="button" @click="modal = null" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form x-modal-form="modal === 'route'" data-modal-reset method="POST" action="{{ route('transport.routes.store') }}" class="space-y-3 px-6 py-4">
                    @csrf
                    <input type="hidden" name="form_key" value="add-route">
                    @include('facilities.transport-route-fields', ['vehicles' => $vehicleOptions, 'submitted' => false])
                    <div data-modal-actions class="flex justify-end gap-2 border-t border-gray-100 pt-3">
                        <button type="button" @click="modal = null" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Add Route</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
        @endif
    </div>
</x-app-layout>