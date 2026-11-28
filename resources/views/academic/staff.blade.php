@extends('layouts.academic')
@section('title', 'Academic Staff')
@section('heading', 'Academic Staff')

@section('header-actions')
    <button class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" onclick="openModal('modal-add')">+ Assign Staff</button>
@endsection

@section('content')
@php
$staff = [
    ['id'=>1,'name'=>'Dr. Sarah Mitchell','email'=>'s.mitchell@uni.edu','dept'=>'Computer Science','org'=>'Faculty of Engineering','manager'=>true,'status'=>'Active'],
    ['id'=>2,'name'=>'Prof. James Okafor','email'=>'j.okafor@uni.edu','dept'=>'Mathematics','org'=>'Faculty of Science','manager'=>false,'status'=>'Active'],
    ['id'=>3,'name'=>'Dr. Priya Nair','email'=>'p.nair@uni.edu','dept'=>'Physics','org'=>'Faculty of Science','manager'=>true,'status'=>'Active'],
    ['id'=>4,'name'=>'Mr. Tom Hargreaves','email'=>'t.hargreaves@uni.edu','dept'=>'Software Engineering','org'=>'Faculty of Engineering','manager'=>false,'status'=>'Inactive'],
    ['id'=>5,'name'=>'Dr. Amina Yusuf','email'=>'a.yusuf@uni.edu','dept'=>'Data Science','org'=>'Faculty of Engineering','manager'=>false,'status'=>'Active'],
];
@endphp

<div class="flex gap-5 items-start">

{{-- Left Tips --}}
<div class="w-56 flex-shrink-0 flex flex-col gap-3">
    <div class="bg-indigo-950 rounded-xl p-5 text-white">
        <div class="text-sm font-bold mb-3">💡 Academic Staff</div>
        <p class="text-xs text-indigo-200 leading-relaxed mb-2">Academic staff are employees assigned to teach or manage subjects within a department.</p>
        <p class="text-xs text-indigo-200 leading-relaxed">A <strong class="text-white">Manager</strong> can oversee scheduling for their department.</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <div class="text-xs font-bold text-indigo-950 mb-2">📊 Summary</div>
        @php
            $active   = count(array_filter($staff, fn($s) => $s['status']==='Active'));
            $managers = count(array_filter($staff, fn($s) => $s['manager']));
            $depts    = count(array_unique(array_column($staff,'dept')));
        @endphp
        @foreach([['Total Staff',count($staff),'text-indigo-600'],['Active',$active,'text-green-600'],['Managers',$managers,'text-sky-500'],['Departments',$depts,'text-amber-500']] as [$l,$v,$c])
        <x-stat-card :value="$v" :label="$l" :accent="$c" :compact="true" class="mb-2" />
        @endforeach
    </div>
    <div class="bg-green-50 border border-green-200 rounded-xl p-3.5">
        <div class="text-xs font-bold text-green-900 mb-1.5">✅ Tip</div>
        <p class="text-xs text-green-800 leading-relaxed">Assign staff to departments before creating timetable slots. Only active staff appear in the slot scheduler.</p>
    </div>
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-3.5">
        <div class="text-xs font-bold text-yellow-900 mb-1.5">⚠️ Note</div>
        <p class="text-xs text-yellow-800 leading-relaxed">Removing a staff member will not delete their existing timetable slots — only future scheduling is affected.</p>
    </div>
</div>

{{-- Right Table --}}
<div class="flex-1">
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
        <span class="text-base font-bold text-indigo-950">{{ count($staff) }} Staff Assigned</span>
        <div class="flex gap-2.5">
            <select class="form-select w-44"><option>All Departments</option><option>Computer Science</option><option>Mathematics</option><option>Physics</option><option>Data Science</option></select>
            <input class="form-input w-52" placeholder="Search staff…" type="text">
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Department</th>
                <th>Organisation</th>
                <th>Manager</th>
                <th>Status</th>
                <th class="row-action-heading">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staff as $s)
            <tr>
                <td>
                    <div class="font-semibold text-sm">{{ $s['name'] }}</div>
                    <div class="text-xs text-gray-400">{{ $s['email'] }}</div>
                </td>
                <td>{{ $s['dept'] }}</td>
                <td>{{ $s['org'] }}</td>
                <td>
                    @if($s['manager'])
                        <span class="badge badge-blue">Manager</span>
                    @else
                        <span class="badge badge-gray">Staff</span>
                    @endif
                </td>
                <td>
                    <span class="badge {{ $s['status']==='Active' ? 'badge-green' : 'badge-red' }}">{{ $s['status'] }}</span>
                </td>
                <td class="row-action-cell">
                    <div class="row-actions">
                        <x-row-action icon="edit" label="Edit" onclick="openModal('modal-edit')" />
                        <x-row-action icon="delete" label="Remove" type="submit" />
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
</div>

{{-- Add Modal --}}
<div id="modal-add" data-modal style="display:none;" class="modal">
    <div class="modal-box">
        <h2 class="text-base font-bold mb-5">Assign Academic Staff</h2>
        <div class="grid gap-3.5">
            <div>
                <label class="form-label">Organisation</label>
                <select class="form-select"><option>Faculty of Engineering</option><option>Faculty of Science</option></select>
            </div>
            <div>
                <label class="form-label">Employee</label>
                <select class="form-select"><option>Select employee…</option><option>Dr. Linda Chow</option><option>Mr. Kevin Patel</option></select>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" id="is-manager" class="w-4 h-4">
                <label for="is-manager" class="text-sm">Assign as Manager</label>
            </div>
        </div>
        <div class="flex justify-end gap-2.5 mt-6">
            <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
            <button class="btn btn-primary">Assign</button>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div id="modal-edit" data-modal style="display:none;" class="modal">
    <div class="modal-box">
        <h2 class="text-base font-bold mb-5">Edit Staff Assignment</h2>
        <div class="grid gap-3.5">
            <div>
                <label class="form-label">Staff Member</label>
                <input class="form-input bg-gray-50" value="Dr. Sarah Mitchell" readonly>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" id="edit-manager" checked class="w-4 h-4">
                <label for="edit-manager" class="text-sm">Manager</label>
            </div>
            <div>
                <label class="form-label">Status</label>
                <select class="form-select"><option>Active</option><option>Inactive</option></select>
            </div>
        </div>
        <div class="flex justify-end gap-2.5 mt-6">
            <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
            <button class="btn btn-primary">Save</button>
        </div>
    </div>
</div>
@endsection
