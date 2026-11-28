@extends('layouts.academic')
@section('title','Subjects / Modules')
@section('heading','Subjects / Modules')
@section('header-actions')
<button class="btn btn-primary" onclick="openModal('modal-add')">+ New Subject</button>
@endsection
@section('content')
@php
$subjects = [
    ['id'=>1,'course'=>'B.Sc Computer Science','dept'=>'CS',   'code'=>'CS101',  'name'=>'Introduction to Programming','type'=>'Lecture','credits'=>3,'status'=>'Active'],
    ['id'=>2,'course'=>'B.Sc Computer Science','dept'=>'CS',   'code'=>'CS201',  'name'=>'Data Structures & Algorithms','type'=>'Lecture','credits'=>4,'status'=>'Active'],
    ['id'=>3,'course'=>'B.Sc Computer Science','dept'=>'CS',   'code'=>'CS301',  'name'=>'Database Systems',           'type'=>'Lab',    'credits'=>3,'status'=>'Active'],
    ['id'=>4,'course'=>'B.Sc Computer Science','dept'=>'CS',   'code'=>'CS401',  'name'=>'Software Engineering',       'type'=>'Lecture','credits'=>4,'status'=>'Active'],
    ['id'=>5,'course'=>'Diploma CS',           'dept'=>'CS',   'code'=>'DCS101', 'name'=>'Web Development',            'type'=>'Lab',    'credits'=>3,'status'=>'Active'],
    ['id'=>6,'course'=>'B.Sc Mathematics',     'dept'=>'Math', 'code'=>'MATH101','name'=>'Calculus I',                 'type'=>'Lecture','credits'=>3,'status'=>'Active'],
    ['id'=>7,'course'=>'B.Sc Mathematics',     'dept'=>'Math', 'code'=>'MATH201','name'=>'Linear Algebra',             'type'=>'Lecture','credits'=>3,'status'=>'Inactive'],
    ['id'=>8,'course'=>'B.Sc Physics',         'dept'=>'Phys', 'code'=>'PHY101', 'name'=>'Physics Fundamentals',       'type'=>'Lecture','credits'=>3,'status'=>'Active'],
    ['id'=>9,'course'=>'B.Sc Physics',         'dept'=>'Phys', 'code'=>'PHY201', 'name'=>'Physics Lab',                'type'=>'Lab',    'credits'=>2,'status'=>'Active'],
    ['id'=>10,'course'=>'M.Sc Data Science',   'dept'=>'DS',   'code'=>'DS401',  'name'=>'Machine Learning',           'type'=>'Workshop','credits'=>4,'status'=>'Active'],
];
$typeClasses=['Lecture'=>'bg-blue-100 text-blue-700','Lab'=>'bg-amber-100 text-amber-700','Workshop'=>'bg-green-100 text-green-700','Tutorial'=>'bg-gray-100 text-gray-600'];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between gap-3">
        <span class="font-semibold text-gray-900 text-sm">{{count($subjects)}} Subjects</span>
        <div class="flex gap-2">
            <select class="form-select" style="width:200px;"><option>All Courses</option></select>
            <select class="form-select" style="width:120px;"><option>All Types</option><option>Lecture</option><option>Lab</option><option>Workshop</option></select>
            <input class="form-input" style="width:180px;" placeholder="Search…" type="text">
        </div>
    </div>
    <table>
        <thead><tr><th>#</th><th>Course</th><th>Code</th><th>Subject Name</th><th>Type</th><th>Credits</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach($subjects as $s)
        <tr>
            <td class="text-gray-400 text-xs">{{$s['id']}}</td>
            <td class="text-gray-500 text-xs">{{$s['course']}}</td>
            <td class="font-mono text-xs font-bold text-blue-600">{{$s['code']}}</td>
            <td class="font-semibold text-gray-900 text-sm">{{$s['name']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $typeClasses[$s['type']] ?? 'bg-gray-100 text-gray-600' }}">{{$s['type']}}</span></td>
            <td class="text-center font-bold text-gray-900">{{$s['credits']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $s['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{$s['status']}}</span></td>
            <td><div class="flex gap-2"><button class="btn btn-secondary btn-sm" onclick="openModal('modal-edit')">Edit</button><button class="btn btn-danger btn-sm">Delete</button></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div id="modal-add" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box">
        <div class="modal-header"><span>New Subject</span><button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button></div>
        <div class="modal-body flex flex-col gap-4">
            <div><label class="form-label">Course</label><select class="form-select"><option>B.Sc Computer Science</option></select></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Subject Code</label><input class="form-input" placeholder="e.g. CS101"></div>
                <div><label class="form-label">Credits</label><input type="number" class="form-input" value="3"></div>
            </div>
            <div><label class="form-label">Subject Name</label><input class="form-input" placeholder="Subject name"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Type</label><select class="form-select"><option>Lecture</option><option>Lab</option><option>Workshop</option></select></div>
                <div><label class="form-label">Status</label><select class="form-select"><option>Active</option><option>Inactive</option></select></div>
            </div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Create Subject</button>
        </div>
    </div>
</div>

<div id="modal-edit" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box">
        <div class="modal-header"><span>Edit Subject</span><button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button></div>
        <div class="modal-body flex flex-col gap-4">
            <div><label class="form-label">Subject Code</label><input class="form-input" value="CS101"></div>
            <div><label class="form-label">Subject Name</label><input class="form-input" value="Introduction to Programming"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Credits</label><input type="number" class="form-input" value="3"></div>
                <div><label class="form-label">Status</label><select class="form-select"><option>Active</option><option>Inactive</option></select></div>
            </div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Save Changes</button>
        </div>
    </div>
</div>
@endsection
