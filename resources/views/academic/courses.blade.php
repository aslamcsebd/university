@extends('layouts.academic')
@section('title','Courses / Programmes')
@section('heading','Courses / Programmes')
@section('header-actions')
<button class="btn btn-primary" onclick="openModal('modal-add')">+ New Course</button>
@endsection
@section('content')
@php
$courses = [
    ['id'=>1,'code'=>'BCS',  'name'=>'Bachelor of Computer Science',    'dept'=>'Computer Science',    'level'=>'Degree', 'duration'=>'3 Years','subjects'=>4,'status'=>'Active'],
    ['id'=>2,'code'=>'DCS',  'name'=>'Diploma in Computer Science',     'dept'=>'Computer Science',    'level'=>'Diploma','duration'=>'2 Years','subjects'=>3,'status'=>'Active'],
    ['id'=>3,'code'=>'BMATH','name'=>'Bachelor of Mathematics',         'dept'=>'Mathematics',         'level'=>'Degree', 'duration'=>'3 Years','subjects'=>2,'status'=>'Active'],
    ['id'=>4,'code'=>'BPHY', 'name'=>'Bachelor of Physics',             'dept'=>'Physics',             'level'=>'Degree', 'duration'=>'3 Years','subjects'=>2,'status'=>'Active'],
    ['id'=>5,'code'=>'MDS',  'name'=>'Master of Data Science',          'dept'=>'Data Science',        'level'=>'Masters','duration'=>'2 Years','subjects'=>2,'status'=>'Active'],
    ['id'=>6,'code'=>'BSWE', 'name'=>'Bachelor of Software Engineering','dept'=>'Software Engineering','level'=>'Degree', 'duration'=>'4 Years','subjects'=>0,'status'=>'Active'],
    ['id'=>7,'code'=>'DSE',  'name'=>'Diploma in Software Engineering', 'dept'=>'Software Engineering','level'=>'Diploma','duration'=>'2 Years','subjects'=>0,'status'=>'Inactive'],
];
$levelStyle=['Degree'=>'bg-indigo-50 text-indigo-700','Diploma'=>'bg-yellow-50 text-yellow-800','Masters'=>'bg-purple-50 text-purple-800','PhD'=>'bg-red-50 text-red-800'];
@endphp
<div class="flex gap-5 items-start">
    {{-- Tips --}}
    <div class="w-56 flex-shrink-0 flex flex-col gap-3">
        <div class="bg-indigo-950 rounded-xl p-5 text-white">
            <div class="text-sm font-bold mb-3">💡 What is a Course?</div>
            <p class="text-xs text-indigo-200 leading-relaxed mb-2">A <strong class="text-white">Course</strong> is a full academic programme — e.g. <em>Bachelor of Computer Science</em>.</p>
            <p class="text-xs text-indigo-200 leading-relaxed">Each course belongs to a <strong class="text-white">Department</strong> and contains multiple <strong class="text-white">Subjects</strong>.</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs font-bold text-indigo-950 mb-2">📊 Summary</div>
            @php $total=count($courses);$active=count(array_filter($courses,fn($c)=>$c['status']==='Active')); @endphp
            @foreach([['Total',$total,'text-indigo-600'],['Active',$active,'text-green-600'],['Inactive',$total-$active,'text-red-500']] as [$l,$v,$c])
            <x-stat-card :value="$v" :label="$l" :accent="$c" :compact="true" class="mb-2" />
            @endforeach
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3.5">
            <div class="text-xs font-bold text-green-900 mb-1.5">✅ Flow</div>
            <p class="text-xs text-green-800 leading-relaxed"><strong>Department</strong> → <strong>Course</strong> → <strong>Subjects</strong> → <strong>Semester</strong></p>
        </div>
    </div>
    {{-- Table --}}
    <div class="flex-1">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between gap-3">
                <span class="text-base font-bold text-indigo-950">{{ count($courses) }} Courses</span>
                <div class="flex gap-2.5">
                    <select class="form-select w-44"><option>All Departments</option><option>Computer Science</option><option>Mathematics</option><option>Physics</option><option>Data Science</option></select>
                    <select class="form-select w-28"><option>All Levels</option><option>Degree</option><option>Diploma</option><option>Masters</option></select>
                    <input class="form-input w-44" placeholder="Search…" type="text">
                </div>
            </div>
            <table>
                <thead><tr><th>Code</th><th>Programme Name</th><th>Department</th><th>Level</th><th>Duration</th><th>Subjects</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
                <tbody>
                @foreach($courses as $c)
                @php $lc=$levelStyle[$c['level']]??'bg-gray-100 text-gray-600'; @endphp
                <tr>
                    <td class="font-extrabold font-mono text-indigo-600">{{ $c['code'] }}</td>
                    <td class="font-bold text-gray-900">{{ $c['name'] }}</td>
                    <td class="text-xs text-gray-500">{{ $c['dept'] }}</td>
                    <td><span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $lc }}">{{ $c['level'] }}</span></td>
                    <td class="text-xs text-gray-500">{{ $c['duration'] }}</td>
                    <td><a href="/academic/subjects" class="font-bold text-indigo-600 no-underline hover:underline">{{ $c['subjects'] }} <span class="text-xs text-gray-400 font-normal">subj.</span></a></td>
                    <td>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $c['status']==='Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $c['status']==='Active' ? 'bg-green-500' : 'bg-red-500' }} inline-block"></span>
                            {{ $c['status'] }}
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
    <div class="flex items-center gap-2.5 mb-5"><div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center text-lg">🎓</div><h2 class="text-base font-bold text-indigo-950 m-0">New Course / Programme</h2></div>
    <div class="grid gap-3.5">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Faculty <span class="text-red-500">*</span></label><select class="form-select"><option>Faculty of Engineering</option><option>Faculty of Science</option></select></div>
            <div><label class="form-label">Department <span class="text-red-500">*</span></label><select class="form-select"><option>Computer Science</option><option>Mathematics</option><option>Physics</option><option>Data Science</option><option>Software Engineering</option></select></div>
        </div>
        <div class="grid grid-cols-[1fr_2fr] gap-3">
            <div><label class="form-label">Course Code <span class="text-red-500">*</span></label><input class="form-input font-mono font-bold" placeholder="e.g. BCS"></div>
            <div><label class="form-label">Programme Name <span class="text-red-500">*</span></label><input class="form-input" placeholder="e.g. Bachelor of Computer Science"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Level</label><select class="form-select"><option>Degree</option><option>Diploma</option><option>Masters</option><option>PhD</option></select></div>
            <div><label class="form-label">Duration</label><select class="form-select"><option>1 Year</option><option>2 Years</option><option>3 Years</option><option>4 Years</option></select></div>
        </div>
        <div><label class="form-label">Status</label><select class="form-select"><option>Active</option><option>Inactive</option></select></div>
    </div>
    <div class="flex justify-end gap-2.5 mt-6"><button class="btn btn-secondary" onclick="closeModal()">Cancel</button><button class="btn btn-primary">Create Course</button></div>
</div></div>
{{-- Edit --}}
<div id="modal-edit" data-modal style="display:none;" class="modal"><div class="modal-box">
    <div class="flex items-center gap-2.5 mb-5"><div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center text-lg">✏️</div><h2 class="text-base font-bold text-indigo-950 m-0">Edit Course</h2></div>
    <div class="grid gap-3.5">
        <div class="grid grid-cols-[1fr_2fr] gap-3">
            <div><label class="form-label">Course Code</label><input class="form-input font-mono font-bold" value="BCS"></div>
            <div><label class="form-label">Programme Name</label><input class="form-input" value="Bachelor of Computer Science"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Level</label><select class="form-select"><option selected>Degree</option><option>Diploma</option><option>Masters</option></select></div>
            <div><label class="form-label">Duration</label><select class="form-select"><option selected>3 Years</option><option>2 Years</option><option>4 Years</option></select></div>
        </div>
        <div><label class="form-label">Status</label><select class="form-select"><option selected>Active</option><option>Inactive</option></select></div>
    </div>
    <div class="flex justify-end gap-2.5 mt-6"><button class="btn btn-secondary" onclick="closeModal()">Cancel</button><button class="btn btn-primary">Save Changes</button></div>
</div></div>
@endsection
