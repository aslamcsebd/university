<x-app-layout>
    <x-slot name="title">Add Staff</x-slot>
    <div class="flex items-center gap-3 mb-6">
        @access('staff.index')
        <a href="{{ route('staff.index') }}" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
        @endaccess
        <h1 class="text-2xl font-bold text-gray-900">Add Staff Member</h1>
    </div>
    @access('staff.store')
    <form method="POST" data-record-form data-modal-unique="{{ route('modal-uniqueness', ['form' => 'staff']) }}" data-record-form-size="wide" action="{{ route('staff.store') }}" enctype="multipart/form-data" class="space-y-5 max-w-4xl">
        @csrf
        {{-- Personal Info --}}
        <div data-record-form-section class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Personal Information</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">First Name <span class="text-red-500">*</span></label><input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('first_name')<p data-modal-server-error="first_name" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Last Name <span class="text-red-500">*</span></label><input type="text" name="last_name" value="{{ old('last_name') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Employee ID <span class="text-red-500">*</span></label><input type="text" name="employee_id" data-modal-unique-field value="{{ old('employee_id', $employeeId) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('employee_id')<p data-modal-server-error="employee_id" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Gender <span class="text-red-500">*</span></label><select name="gender" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="">—</option><option value="male" {{ old('gender')=='male'?'selected':'' }}>Male</option><option value="female" {{ old('gender')=='female'?'selected':'' }}>Female</option><option value="other" {{ old('gender')=='other'?'selected':'' }}>Other</option></select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label><input type="date" name="dob" value="{{ old('dob') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Blood Group</label><input type="text" name="blood_group" value="{{ old('blood_group') }}" placeholder="A+, B-, O+" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Phone</label><input type="text" name="phone" value="{{ old('phone') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Personal Email</label><input type="email" name="personal_email" value="{{ old('personal_email') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Photo</label><input type="file" name="photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700"></div>
                <div class="sm:col-span-2 lg:col-span-3"><label class="block text-sm font-medium text-gray-700 mb-1">Address</label><textarea name="address" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address') }}</textarea></div>
            </div>
        </div>
        {{-- Employment Info --}}
        <div data-record-form-section class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Employment Details</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div><x-searchable-select id="department_id" name="department_id" label="Department" :options="$departments->map(fn($d)=>['id'=>$d->id,'name'=>$d->name])" :selected="old('department_id')" required />@error('department_id')<p data-modal-server-error="department_id" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div><x-searchable-select id="designation_id" name="designation_id" label="Designation" :options="$designations->map(fn($d)=>['id'=>$d->id,'name'=>$d->name])" :selected="old('designation_id')" required />@error('designation_id')<p data-modal-server-error="designation_id" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div><x-searchable-select id="work_shift_id" name="work_shift_id" label="Work Shift" :options="$workShifts->map(fn($s)=>['id'=>$s->id,'name'=>$s->name])" :selected="old('work_shift_id')" /></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Employment Type <span class="text-red-500">*</span></label><select name="employment_type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><option value="permanent" {{ old('employment_type','permanent')=='permanent'?'selected':'' }}>Permanent</option><option value="contract" {{ old('employment_type')=='contract'?'selected':'' }}>Contract</option><option value="part_time" {{ old('employment_type')=='part_time'?'selected':'' }}>Part Time</option><option value="visiting" {{ old('employment_type')=='visiting'?'selected':'' }}>Visiting</option></select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Join Date <span class="text-red-500">*</span></label><input type="date" name="join_date" value="{{ old('join_date') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Contract End Date</label><input type="date" name="contract_end_date" value="{{ old('contract_end_date') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Highest Degree</label><input type="text" name="highest_degree" value="{{ old('highest_degree') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Institution</label><input type="text" name="institution" value="{{ old('institution') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Experience (Years)</label><input type="number" name="experience_years" value="{{ old('experience_years', 0) }}" min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
            </div>
        </div>
        {{-- User Account --}}
        <div data-record-form-section class="bg-white rounded-xl border border-gray-200 p-6" x-data="{ create: {{ old('create_account') ? 'true' : 'false' }} }">
            <div class="flex items-center gap-3 mb-4">
                <input type="checkbox" name="create_account" id="create_account" value="1" x-model="create" {{ old('create_account') ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                <h3 class="font-semibold text-gray-900">Create Login Account</h3>
            </div>
            <div x-show="create" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label><input type="email" name="email" :required="create" :disabled="!create" data-modal-unique-field value="{{ old('email') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('email')<p data-modal-server-error="email" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label><input type="password" name="password" minlength="8" :required="create" :disabled="!create" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><p class="text-xs text-gray-400 mt-1">Min 8 characters</p></div>
            </div>
        </div>
        <div data-record-form-actions class="flex gap-3">
                @access('staff.index')
                <a data-record-form-cancel href="{{ route('staff.index') }}" class="px-5 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</a>
                @endaccess
                <button type="submit" class="ml-auto px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Create Staff</button>
            </div>
    </form>
            @endaccess
</x-app-layout>
