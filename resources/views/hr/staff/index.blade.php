<x-app-layout>
    <x-slot name="title">Staff List</x-slot>
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Staff List</h1><p class="text-sm text-gray-500 mt-1">Manage all staff members</p></div>
        @access('staff.create')
        <button onclick="document.getElementById('createStaffModal').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Staff
        </button>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or ID..." class="flex-1 min-w-48 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <select name="department" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Departments</option>
                @foreach($departments as $d)<option value="{{ $d->id }}" {{ request('department') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>@endforeach
            </select>
            <select name="type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Types</option>
                <option value="permanent" {{ request('type') == 'permanent' ? 'selected' : '' }}>Permanent</option>
                <option value="contract" {{ request('type') == 'contract' ? 'selected' : '' }}>Contract</option>
                <option value="part_time" {{ request('type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                <option value="visiting" {{ request('type') == 'visiting' ? 'selected' : '' }}>Visiting</option>
            </select>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">Filter</button>
            @if(request()->hasAny(['search','department','type','status']))@access('staff.index')
<a href="{{ route('staff.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
        @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Staff</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Employee ID</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Department</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Designation</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Type</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Join Date</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                    <th class="text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($staff as $member)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $member->photo_url }}" class="w-8 h-8 rounded-full object-cover" alt="">
                            <div>
                                <p class="font-medium text-gray-900">{{ $member->full_name }}</p>
                                <p class="text-xs text-gray-400">{{ $member->personal_email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 font-mono text-xs text-blue-600">{{ $member->employee_id }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $member->department?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $member->designation?->name ?? '—' }}</td>
                    <td class="px-5 py-3"><span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full text-xs">{{ ucfirst(str_replace('_',' ',$member->employment_type)) }}</span></td>
                    <td class="px-5 py-3 text-gray-500">{{ $member->join_date?->format('d M Y') ?? '—' }}</td>
                    <td class="px-5 py-3"><x-record-status-switch :record="$member" /></td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            @access('staff.show')
                            <a href="{{ route('staff.show', $member) }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                            @endaccess
                            @access('staff.edit')
                            <a href="{{ route('staff.edit', $member) }}" class="p-1.5 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            @endaccess
                            @access('staff.destroy')
                            <form method="POST" action="{{ route('staff.destroy', $member) }}" onsubmit="return confirm('Delete this staff member?')">@csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-gray-400">No staff found. @access('staff.create')
<button onclick="document.getElementById('createStaffModal').classList.remove('hidden')" class="text-blue-600">Add one →</button>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($staff->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $staff->links() }}</div>@endif
    </div>

    {{-- Create Staff Modal --}}
    @access('staff.create')
    <div id="createStaffModal" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" onclick="document.getElementById('createStaffModal').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 sticky top-0 bg-white z-10">
                <h2 class="text-base font-semibold text-gray-900">Add Staff Member</h2>
                <button type="button" onclick="document.getElementById('createStaffModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            @access('staff.store')
            <form method="POST" action="{{ route('staff.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="px-6 py-4 space-y-5">
                    {{-- Personal Info --}}
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Personal Information</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">First Name <span class="text-red-500">*</span></label><input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Last Name <span class="text-red-500">*</span></label><input type="text" name="last_name" value="{{ old('last_name') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Employee ID <span class="text-red-500">*</span></label><input type="text" name="employee_id" value="{{ old('employee_id', $employeeId) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('employee_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Gender <span class="text-red-500">*</span></label><select name="gender" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">—</option><option value="male" {{ old('gender')=='male'?'selected':'' }}>Male</option><option value="female" {{ old('gender')=='female'?'selected':'' }}>Female</option><option value="other" {{ old('gender')=='other'?'selected':'' }}>Other</option></select></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label><input type="date" name="dob" value="{{ old('dob') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Phone</label><input type="text" name="phone" value="{{ old('phone') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Personal Email</label><input type="email" name="personal_email" value="{{ old('personal_email') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Photo</label><input type="file" name="photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700"></div>
                            <div class="sm:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Address</label><textarea name="address" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address') }}</textarea></div>
                        </div>
                    </div>
                    {{-- Employment --}}
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Employment Details</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Department <span class="text-red-500">*</span></label><select name="department_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">—</option>@foreach($departments as $d)<option value="{{ $d->id }}" {{ old('department_id')==$d->id?'selected':'' }}>{{ $d->name }}</option>@endforeach</select>@error('department_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Designation <span class="text-red-500">*</span></label><select name="designation_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">—</option>@foreach($designations as $d)<option value="{{ $d->id }}" {{ old('designation_id')==$d->id?'selected':'' }}>{{ $d->name }}</option>@endforeach</select>@error('designation_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Work Shift</label><select name="work_shift_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">—</option>@foreach($workShifts as $s)<option value="{{ $s->id }}" {{ old('work_shift_id')==$s->id?'selected':'' }}>{{ $s->name }}</option>@endforeach</select></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Employment Type <span class="text-red-500">*</span></label><select name="employment_type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="permanent" {{ old('employment_type','permanent')=='permanent'?'selected':'' }}>Permanent</option><option value="contract" {{ old('employment_type')=='contract'?'selected':'' }}>Contract</option><option value="part_time" {{ old('employment_type')=='part_time'?'selected':'' }}>Part Time</option><option value="visiting" {{ old('employment_type')=='visiting'?'selected':'' }}>Visiting</option></select></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Join Date <span class="text-red-500">*</span></label><input type="date" name="join_date" value="{{ old('join_date') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Highest Degree</label><input type="text" name="highest_degree" value="{{ old('highest_degree') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        </div>
                    </div>
                    {{-- Login Account --}}
                    <div x-data="{ create: {{ old('create_account') ? 'true' : 'false' }} }">
                        <div class="flex items-center gap-3 mb-3">
                            <input type="checkbox" name="create_account" id="modal_create_account" value="1" x-model="create" {{ old('create_account') ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                            <h3 class="text-sm font-semibold text-gray-700">Create Login Account</h3>
                        </div>
                        <div x-show="create" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label><input type="email" name="email" value="{{ old('email') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-1">Password</label><input type="password" name="password" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><p class="text-xs text-gray-400 mt-1">Min 8 characters</p></div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('createStaffModal').classList.add('hidden')"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Create Staff</button>
                </div>
            </form>
            @endaccess
        </div>
    </div>
    @endaccess

</x-app-layout>
