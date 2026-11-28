@extends('layouts.academic')
@section('title','Departments')
@section('heading','Departments')
@section('header-actions')
<button class="btn btn-primary" onclick="openModal('modal-add')">+ New Department</button>
@endsection
@section('content')
@php
$depts = [
    ['id'=>1,'code'=>'CS',  'name'=>'Computer Science',    'faculty'=>'Faculty of Engineering','hod'=>'Dr. Sarah Mitchell','staff'=>5,'courses'=>2,'status'=>'Active'],
    ['id'=>2,'code'=>'MATH','name'=>'Mathematics',          'faculty'=>'Faculty of Science',   'hod'=>'Prof. James Okafor','staff'=>3,'courses'=>1,'status'=>'Active'],
    ['id'=>3,'code'=>'PHY', 'name'=>'Physics',              'faculty'=>'Faculty of Science',   'hod'=>'Dr. Priya Nair',    'staff'=>4,'courses'=>1,'status'=>'Active'],
    ['id'=>4,'code'=>'DS',  'name'=>'Data Science',         'faculty'=>'Faculty of Engineering','hod'=>'Dr. Amina Yusuf', 'staff'=>3,'courses'=>1,'status'=>'Active'],
    ['id'=>5,'code'=>'SWE', 'name'=>'Software Engineering', 'faculty'=>'Faculty of Engineering','hod'=>'—',               'staff'=>2,'courses'=>2,'status'=>'Inactive'],
];
@endphp
<div class="flex gap-5 items-start">
    {{-- Tips --}}
    <div class="w-56 flex-shrink-0 flex flex-col gap-3">
        <div class="bg-indigo-950 rounded-xl p-5 text-white">
            <div class="text-sm font-bold mb-3">💡 What is a Department?</div>
            <p class="text-xs text-indigo-200 leading-relaxed mb-2">A <strong class="text-white">Department</strong> is an academic unit within a Faculty — e.g. <em>Computer Science</em> under <em>Faculty of Engineering</em>.</p>
            <p class="text-xs text-indigo-200 leading-relaxed">Departments own <strong class="text-white">Courses</strong>, <strong class="text-white">Staff</strong> and <strong class="text-white">Semesters</strong>.</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs font-bold text-indigo-950 mb-2">📊 Summary</div>
            @foreach([['Total',count($depts),'text-indigo-600'],['Active',count(array_filter($depts,fn($d)=>$d['status']==='Active')),'text-green-600'],['Inactive',count(array_filter($depts,fn($d)=>$d['status']==='Inactive')),'text-red-500']] as [$l,$v,$c])
            <x-stat-card :value="$v" :label="$l" :accent="$c" :compact="true" class="mb-2" />
            @endforeach
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3.5">
            <div class="text-xs font-bold text-green-900 mb-1.5">✅ Start Here</div>
            <p class="text-xs text-green-800 leading-relaxed">Create <strong>Departments</strong> first. Then add <strong>Courses</strong> and <strong>Subjects</strong> under each department.</p>
        </div>
    </div>
    {{-- Table --}}
    <div class="flex-1">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                <span class="text-base font-bold text-indigo-950">{{ count($depts) }} Departments</span>
                <input class="form-input w-56" placeholder="Search departments…" type="text">
            </div>
            <table>
                <thead><tr><th>Code</th><th>Department Name</th><th>Faculty</th><th>Head of Dept</th><th>Staff</th><th>Courses</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
                <tbody>
                @foreach($depts as $d)
                <tr>
                    <td class="font-extrabold font-mono text-indigo-600">{{ $d['code'] }}</td>
                    <td class="font-bold text-gray-900">{{ $d['name'] }}</td>
                    <td class="text-xs text-gray-500">{{ $d['faculty'] }}</td>
                    <td class="text-xs">{{ $d['hod'] }}</td>
                    <td class="font-bold text-sky-500">{{ $d['staff'] }}</td>
                    <td class="font-bold text-amber-500">{{ $d['courses'] }}</td>
                    <td>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $d['status']==='Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $d['status']==='Active' ? 'bg-green-500' : 'bg-red-500' }} inline-block"></span>
                            {{ $d['status'] }}
                        </span>
                    </td>
                    <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" onclick="openModal('modal-edit')" /><x-row-action icon="delete" label="Delete" type="submit" /></div></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
{{-- Add --}}
<div id="modal-add" data-modal style="display:none;" class="modal"><div class="modal-box">
    <div class="flex items-center gap-2.5 mb-5"><div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center text-lg">🏛️</div><h2 class="text-base font-bold text-indigo-950 m-0">New Department</h2></div>
    <div class="grid gap-3.5">
        <div><label class="form-label">Faculty / Organisation <span class="text-red-500">*</span></label><select class="form-select"><option>Faculty of Engineering</option><option>Faculty of Science</option></select></div>
        <div class="grid grid-cols-[1fr_2fr] gap-3">
            <div><label class="form-label">Dept Code <span class="text-red-500">*</span></label><input class="form-input font-mono font-bold" placeholder="e.g. CS"></div>
            <div><label class="form-label">Department Name <span class="text-red-500">*</span></label><input class="form-input" placeholder="e.g. Computer Science"></div>
        </div>
        <div><label class="form-label">Head of Department</label><select class="form-select"><option>— Select Staff —</option><option>Dr. Sarah Mitchell</option><option>Prof. James Okafor</option><option>Dr. Priya Nair</option></select></div>
        <div><label class="form-label">Status</label><select class="form-select"><option>Active</option><option>Inactive</option></select></div>
    </div>
    <div class="flex justify-end gap-2.5 mt-6"><button class="btn btn-secondary" onclick="closeModal()">Cancel</button><button class="btn btn-primary">Create Department</button></div>
</div></div>
{{-- Edit --}}
<div id="modal-edit" data-modal style="display:none;" class="modal"><div class="modal-box">
    <div class="flex items-center gap-2.5 mb-5"><div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center text-lg">✏️</div><h2 class="text-base font-bold text-indigo-950 m-0">Edit Department</h2></div>
    <div class="grid gap-3.5">
        <div class="grid grid-cols-[1fr_2fr] gap-3">
            <div><label class="form-label">Dept Code</label><input class="form-input font-mono font-bold" value="CS"></div>
            <div><label class="form-label">Department Name</label><input class="form-input" value="Computer Science"></div>
        </div>
        <div><label class="form-label">Head of Department</label><select class="form-select"><option selected>Dr. Sarah Mitchell</option><option>Prof. James Okafor</option></select></div>
        <div><label class="form-label">Status</label><select class="form-select"><option selected>Active</option><option>Inactive</option></select></div>
    </div>
    <div class="flex justify-end gap-2.5 mt-6"><button class="btn btn-secondary" onclick="closeModal()">Cancel</button><button class="btn btn-primary">Save Changes</button></div>
</div></div>
@endsection
