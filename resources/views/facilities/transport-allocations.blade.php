<x-app-layout>
    <x-slot name="title">Transport Allocations</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Transport Allocations</h1>
            <p class="text-sm text-gray-500 mt-1">Assign students and staff to transport routes</p>
        </div>
        @access('transport.allocate')
        <button onclick="document.getElementById('addAllocationModal').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Allocation
        </button>
        @endaccess
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        @foreach([
            ['Active Allocations', $currentCounts->sum(), '🚌'],
            ['Students', $currentCounts->get('student', 0), '🎓'],
            ['Staff', $currentCounts->get('staff', 0), '👤'],
            ['Active Routes', $routeCount, '🗺'],
        ] as $s)
        <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center justify-between">
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $s[1] }}</p>
                <p class="text-sm text-gray-500 mt-0.5">{{ $s[0] }}</p>
            </div>
            <span class="text-3xl">{{ $s[2] }}</span>
        </div>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">#</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Person</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Type</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Route</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Vehicle</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Stop</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Fare</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Start Date</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                    <th class="text-right px-5 py-3 font-medium text-gray-600">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($allocations as $i => $alloc)
                @php
                    if ($alloc->person_type === 'student') {
                        $person = $students->get($alloc->person_id);
                        $name   = $person ? $person->full_name : '—';
                        $sub    = $person ? ($person->student_id ?? '') : '';
                    } else {
                        $person = $staffList->get($alloc->person_id);
                        $name   = $person ? $person->full_name : '—';
                        $sub    = $person ? ($person->employee_id ?? '') : '';
                    }
                    $stop = $alloc->stop_id ? $alloc->route?->stops->firstWhere('id', $alloc->stop_id) : null;
                    $fare = $alloc->route?->fare;
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-400">{{ $allocations->firstItem() + $i }}</td>
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-900">{{ $name }}</p>
                        @if($sub)<p class="text-xs text-gray-400 font-mono">{{ $sub }}</p>@endif
                    </td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $alloc->person_type === 'student' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ ucfirst($alloc->person_type) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $alloc->route->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $alloc->route->vehicle->plate_no ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $stop?->name ?? '—' }}</td>
                    <td class="px-5 py-3 font-semibold text-gray-900">
                        {{ $fare > 0 ? '$'.number_format($fare, 2) : '—' }}
                    </td>
                    <td class="px-5 py-3 text-gray-500">{{ $alloc->start_date?->format('d M Y') ?? '—' }}</td>
                    <td class="px-5 py-3">
                        <x-record-status-switch :record="$alloc" />
                    </td>
                    <td class="px-5 py-3 text-right">
                        @if(!$alloc->end_date)
                        @access('transport.deallocate')
                        <form method="POST" action="{{ route('transport.deallocate', $alloc) }}"
                              data-confirm="End this transport allocation?">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-medium hover:bg-red-200">
                                End Allocation
                            </button>
                        </form>
                        @endaccess
                        @else
                        <span class="text-xs text-gray-400">Ended {{ $alloc->end_date?->format('d M Y') }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="px-5 py-12 text-center text-gray-400">
                        No allocations yet.
                        @access('transport.allocate')
                        <button onclick="document.getElementById('addAllocationModal').classList.remove('hidden')"
                                class="text-blue-600 ml-1">Add one →</button>
                        @endaccess
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($allocations->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">{{ $allocations->links() }}</div>
        @endif
    </div>

    {{-- Add Allocation Modal --}}
    @access('transport.allocate')
    <div id="addAllocationModal" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" onclick="document.getElementById('addAllocationModal').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-lg">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-base font-semibold text-gray-900">Add Transport Allocation</h2>
                <button type="button" onclick="document.getElementById('addAllocationModal').classList.add('hidden')"
                        class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" action="{{ route('transport.allocate') }}">
                @csrf
                <div class="px-6 py-4 space-y-4">

                    {{-- Person Type --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Person Type <span class="text-red-500">*</span></label>
                        <select name="person_type" id="person_type" required onchange="switchPersonList(this.value)"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('person_type') border-red-400 @enderror">
                            <option value="student" {{ old('person_type','student') === 'student' ? 'selected' : '' }}>Student</option>
                            <option value="staff"   {{ old('person_type') === 'staff' ? 'selected' : '' }}>Staff</option>
                        </select>
                        @error('person_type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div id="student-field" class="{{ old('person_type') === 'staff' ? 'hidden' : '' }}">
                        <x-searchable-select id="transport-student" name="person_id_student" label="Student" :options="$studentOptions" :selected="old('person_id_student')" />
                    </div>

                    <div id="staff-field" class="{{ old('person_type') === 'staff' ? '' : 'hidden' }}">
                        <x-searchable-select id="transport-staff" name="person_id_staff" label="Staff" :options="$staffOptions" :selected="old('person_id_staff')" />
                    </div>

                    @error('person_id')<p class="text-red-500 text-xs -mt-2">{{ $message }}</p>@enderror

                    {{-- Route --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Route <span class="text-red-500">*</span></label>
                        <select name="route_id" id="route_select" required onchange="updateFareAndStops(this)"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('route_id') border-red-400 @enderror">
                            <option value="">— Select Route —</option>
                            @foreach($allRoutes as $route)
                            <option value="{{ $route->id }}"
                                    data-fare="{{ $route->fare }}"
                                    data-vehicle="{{ $route->vehicle->plate_no ?? '—' }}"
                                    data-from="{{ $route->from_location }}"
                                    data-to="{{ $route->to_location }}"
                                    {{ old('route_id') === $route->id ? 'selected' : '' }}>
                                {{ $route->name }}
                                @if($route->fare > 0) — ${{ number_format($route->fare,2) }}/month @endif
                            </option>
                            @endforeach
                        </select>
                        @error('route_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Route info panel --}}
                    <div id="route-info" class="hidden bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 text-sm space-y-1">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Vehicle</span>
                            <span class="font-medium text-gray-900" id="info-vehicle">—</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">From → To</span>
                            <span class="font-medium text-gray-900" id="info-route">—</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Monthly Fare</span>
                            <span class="font-bold text-blue-700" id="info-fare">—</span>
                        </div>
                    </div>

                    {{-- Stop --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pickup Stop</label>
                        <select name="stop_id" id="stop_select"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">— Select Route first —</option>
                        </select>
                        @error('stop_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Start Date --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
                        <input type="date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('start_date') border-red-400 @enderror">
                        @error('start_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                </div>
                <div class="flex justify-end gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('addAllocationModal').classList.add('hidden')"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        Allocate
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endaccess

    @access('transport.allocate')
    @php
        $routeStops = $allRoutes->mapWithKeys(fn ($route) => [$route->id => $route->stops->map(fn ($stop) => [
            'id' => $stop->id, 'name' => $stop->name, 'time' => $stop->pickup_time,
        ])]);
    @endphp
    <script>
    const routeStops = @js($routeStops);

    function switchPersonList(type) {
        document.getElementById('student-field').classList.toggle('hidden', type !== 'student');
        document.getElementById('staff-field').classList.toggle('hidden', type !== 'staff');
    }

    function updateFareAndStops(sel, selectedStop = '') {
        const opt = sel.options[sel.selectedIndex];
        const stopSelect = document.getElementById('stop_select');
        if (!opt.value) {
            document.getElementById('route-info').classList.add('hidden');
            stopSelect.replaceChildren(new Option('— Select Route first —', ''));
            return;
        }
        // Show info panel
        const fare = parseFloat(opt.dataset.fare) || 0;
        document.getElementById('info-vehicle').textContent = opt.dataset.vehicle || '—';
        document.getElementById('info-route').textContent   = (opt.dataset.from || '—') + ' → ' + (opt.dataset.to || '—');
        document.getElementById('info-fare').textContent    = fare > 0 ? '$' + fare.toFixed(2) + ' / month' : 'Free';
        document.getElementById('route-info').classList.remove('hidden');

        // Populate stops
        const stops = routeStops[opt.value] || [];
        stopSelect.replaceChildren(new Option('— No specific stop —', ''));
        stops.forEach(s => {
            const label = s.name + (s.time ? ' (' + s.time + ')' : '');
            stopSelect.add(new Option(label, s.id, false, s.id === selectedStop));
        });
    }

    // Trigger on load if old value exists
    document.addEventListener('DOMContentLoaded', () => {
        const sel = document.getElementById('route_select');
        if (sel && sel.value) updateFareAndStops(sel, @js(old('stop_id')));
    });
    </script>
    @endaccess

</x-app-layout>
