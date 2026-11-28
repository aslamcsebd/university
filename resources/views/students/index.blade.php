<x-app-layout>
    <x-slot name="title">Students</x-slot>
    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { first_name: '', last_name: '', gender: '', dob: '', phone: '', email: '', address: '', program_id: '', batch_id: '', admission_date: '', guardian_name: '', guardian_phone: '', guardian_relation: '' },
        openCreate() { this.mode = 'create'; this.id = null; this.form = { first_name: '', last_name: '', gender: '', dob: '', phone: '', email: '', address: '', program_id: '', batch_id: '', admission_date: '', guardian_name: '', guardian_phone: '', guardian_relation: '' }; this.open = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ first_name: '', last_name: '', gender: '', dob: '', phone: '', email: '', address: '', program_id: '', batch_id: '', admission_date: '', guardian_name: '', guardian_phone: '', guardian_relation: '' }, data); this.open = true; }
    }">
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Students</h1><p class="text-sm text-gray-500 mt-1">{{ number_format($students->total()) }} students found</p></div>
        @access('students.create')
        <button type="button" @click="openCreate()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Student
        </button>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, ID or email..." class="flex-1 min-w-48 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <select name="program" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Programs</option>
                @foreach($programs as $p)<option value="{{ $p->id }}" {{ request('program')==$p->id?'selected':'' }}>{{ $p->name }}</option>@endforeach
            </select>
            <select name="batch" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Batches</option>
                @foreach($batches as $b)<option value="{{ $b->id }}" {{ request('batch')==$b->id?'selected':'' }}>{{ $b->name }}</option>@endforeach
            </select>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                @foreach($statuses as $s)<option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">Filter</button>
            @if(request()->hasAny(['search','program','batch','status']))@access('students.index')
<a href="{{ route('students.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
        @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Student</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Student ID</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Program</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Batch</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Admission</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <x-avatar :name="$student->full_name" :photo="$student->photo" class="w-8 h-8" />
                            <div>
                                <p class="font-medium text-gray-900">{{ $student->full_name }}</p>
                                <p class="text-xs text-gray-400">{{ $student->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 font-mono text-xs text-purple-600 font-medium">{{ $student->student_id }}</td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $student->program?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $student->batch?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $student->admission_date?->format('d M Y') ?? '—' }}</td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$student" hide-label /></td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @access('students.show')
                            <x-row-action icon="view" label="View" href="{{ route('students.show', $student) }}" />
                            @endaccess
                            @access('students.edit')
                            <button type="button" class="row-action" title="Edit"
                                    @click="openEdit('{{ $student->id }}', {{ \Illuminate\Support\Js::from([
                                        'first_name' => $student->first_name,
                                        'last_name' => $student->last_name,
                                        'gender' => $student->gender,
                                        'dob' => $student->dob?->format('Y-m-d'),
                                        'phone' => $student->phone,
                                        'email' => $student->email,
                                        'address' => $student->address,
                                        'program_id' => $student->program_id,
                                        'batch_id' => $student->batch_id,
                                        'admission_date' => $student->admission_date?->format('Y-m-d'),
                                        'guardian_name' => $student->guardian_name,
                                        'guardian_phone' => $student->guardian_phone,
                                        'guardian_relation' => $student->guardian_relation,
                                    ]) }})">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            @endaccess
                            @access('students.destroy')
                            <form method="POST" action="{{ route('students.destroy', $student) }}" data-confirm="Delete student?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400">No students found. @access('students.create')
<button type="button" @click="openCreate()" class="text-blue-600">Add one →</button>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($students->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $students->links() }}</div>@endif
    </div>

    {{-- Create / Edit Student Modal --}}
    @access('students.create')
    <div :class="open ? '' : 'hidden'" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 sticky top-0 bg-white z-10">
                <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Student' : 'Add Student'"></h2>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            @access('students.update')
            <form :action="mode === 'edit' ? '{{ url('/students') }}/' + id : '{{ route('students.store') }}'" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                <div class="px-6 py-4 space-y-5">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Personal Information</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">First Name <span class="text-red-500">*</span></label><input type="text" name="first_name" x-model="form.first_name" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Last Name <span class="text-red-500">*</span></label><input type="text" name="last_name" x-model="form.last_name" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Gender <span class="text-red-500">*</span></label><select name="gender" x-model="form.gender" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">—</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label><input type="date" name="dob" x-model="form.dob" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Phone</label><input type="text" name="phone" x-model="form.phone" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" x-model="form.email" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div x-show="mode === 'create'"><label class="block text-sm font-medium text-gray-700 mb-1">Photo</label><input type="file" name="photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700"></div>
                            <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Address</label><textarea name="address" x-model="form.address" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea></div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Academic Information</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Program <span class="text-red-500">*</span></label><select name="program_id" x-model="form.program_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">—</option>@foreach($programs as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select>@error('program_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Batch <span class="text-red-500">*</span></label><select name="batch_id" x-model="form.batch_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">—</option>@foreach($batches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select>@error('batch_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Admission Date <span class="text-red-500">*</span></label><input type="date" name="admission_date" x-model="form.admission_date" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Guardian Information</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Guardian Name</label><input type="text" name="guardian_name" x-model="form.guardian_name" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Guardian Phone</label><input type="text" name="guardian_phone" x-model="form.guardian_phone" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Relation</label><input type="text" name="guardian_relation" x-model="form.guardian_relation" placeholder="Father, Mother, etc." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        </div>
                    </div>
                    <div x-show="mode === 'create'">
                        <h3 class="text-sm font-semibold text-gray-700 mb-1">Login Account <span class="text-xs font-normal text-gray-400">(optional)</span></h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Login Email</label><input type="email" name="email_account" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('email_account')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Password</label><input type="password" name="password" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><p class="text-xs text-gray-400 mt-1">Default: Password@123 if left blank</p></div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" @click="open = false"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="mode === 'edit' ? 'Update Student' : 'Create Student'"></span>
                    </button>
                </div>
            </form>
            @endaccess
        </div>
    </div>
    @endaccess
    </div>

</x-app-layout>