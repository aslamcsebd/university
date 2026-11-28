@extends('layouts.academic')
@section('title','Semesters')
@section('heading','Semesters')
@section('header-actions')
<button class="btn btn-primary" onclick="openModal('modal-add')">+ New Semester</button>
@endsection
@section('content')
@php
$semesters = [
    ['id'=>1,'name'=>'Semester 1 2025','dept'=>'Computer Science',   'course'=>'Bachelor of Computer Science','year'=>2025,'sem'=>1,'start'=>'2025-01-13','end'=>'2025-05-09','subjects'=>['CS101','CS201','CS301'],'status'=>'Active'],
    ['id'=>2,'name'=>'Semester 2 2025','dept'=>'Computer Science',   'course'=>'Bachelor of Computer Science','year'=>2025,'sem'=>2,'start'=>'2025-06-02','end'=>'2025-09-26','subjects'=>['CS401'],'status'=>'Upcoming'],
    ['id'=>3,'name'=>'Semester 1 2025','dept'=>'Mathematics',        'course'=>'Bachelor of Mathematics',     'year'=>2025,'sem'=>1,'start'=>'2025-01-13','end'=>'2025-05-09','subjects'=>['MATH101','MATH201'],'status'=>'Active'],
    ['id'=>4,'name'=>'Semester 1 2025','dept'=>'Physics',            'course'=>'Bachelor of Physics',         'year'=>2025,'sem'=>1,'start'=>'2025-01-13','end'=>'2025-05-09','subjects'=>['PHY101','PHY201'],'status'=>'Active'],
    ['id'=>5,'name'=>'Semester 1 2025','dept'=>'Data Science',       'course'=>'Master of Data Science',      'year'=>2025,'sem'=>1,'start'=>'2025-01-13','end'=>'2025-05-09','subjects'=>['DS401'],'status'=>'Active'],
    ['id'=>6,'name'=>'Semester 2 2024','dept'=>'Computer Science',   'course'=>'Bachelor of Computer Science','year'=>2024,'sem'=>2,'start'=>'2024-06-03','end'=>'2024-09-27','subjects'=>['CS101','CS201'],'status'=>'Completed'],
];
@endphp
<div class="flex gap-5 items-start">
    {{-- Tips --}}
    <div class="w-56 flex-shrink-0 flex flex-col gap-3">
        <div class="bg-indigo-950 rounded-xl p-5 text-white">
            <div class="text-sm font-bold mb-3">💡 What is a Semester?</div>
            <p class="text-xs text-indigo-200 leading-relaxed mb-2">A <strong class="text-white">Semester</strong> is a time period within a Department's Course — e.g. <em>Semester 1 2025 for BCS</em>.</p>
            <p class="text-xs text-indigo-200 leading-relaxed">Each semester links a <strong class="text-white">Course</strong> with selected <strong class="text-white">Subjects</strong> for that period.</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs font-bold text-indigo-950 mb-2">📊 Summary</div>
            @php
                $total=count($semesters);
                $active=count(array_filter($semesters,fn($s)=>$s['status']==='Active'));
                $upcoming=count(array_filter($semesters,fn($s)=>$s['status']==='Upcoming'));
                $completed=count(array_filter($semesters,fn($s)=>$s['status']==='Completed'));
            @endphp
            @foreach([['Total',$total,'text-indigo-600'],['Active',$active,'text-green-600'],['Upcoming',$upcoming,'text-blue-600'],['Completed',$completed,'text-gray-400']] as [$l,$v,$c])
            <x-stat-card :value="$v" :label="$l" :accent="$c" :compact="true" class="mb-2" />
            @endforeach
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-3.5">
            <div class="text-xs font-bold text-yellow-900 mb-1.5">⚠️ Note</div>
            <p class="text-xs text-yellow-800 leading-relaxed">Only <strong>Active</strong> semesters can have timetable slots created against them.</p>
        </div>
    </div>
    {{-- Table --}}
    <div class="flex-1">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between gap-3">
                <span class="text-base font-bold text-indigo-950">{{ count($semesters) }} Semesters</span>
                <div class="flex gap-2.5">
                    <select class="form-select w-44"><option>All Departments</option><option>Computer Science</option><option>Mathematics</option><option>Physics</option><option>Data Science</option></select>
                    <select class="form-select w-28"><option>All Years</option><option>2025</option><option>2024</option></select>
                    <select class="form-select w-32"><option>All Statuses</option><option>Active</option><option>Upcoming</option><option>Completed</option></select>
                </div>
            </div>
            <table>
                <thead><tr><th>Semester</th><th>Department</th><th>Course</th><th>Period</th><th>Subjects</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
                <tbody>
                @foreach($semesters as $s)
                @php
                    $weeks=round((strtotime($s['end'])-strtotime($s['start']))/604800);
                    $sc = match($s['status']) { 'Active' => 'bg-green-100 text-green-800', 'Upcoming' => 'bg-blue-100 text-blue-800', default => 'bg-gray-100 text-gray-600' };
                    $dot = match($s['status']) { 'Active' => 'bg-green-500', 'Upcoming' => 'bg-blue-500', default => 'bg-gray-400' };
                @endphp
                <tr>
                    <td>
                        <div class="font-bold text-gray-900">{{ $s['name'] }}</div>
                        <div class="text-xs text-gray-400">Year {{ $s['year'] }} · Sem {{ $s['sem'] }}</div>
                    </td>
                    <td class="text-xs text-gray-500">{{ $s['dept'] }}</td>
                    <td class="text-xs font-semibold text-indigo-700">{{ $s['course'] }}</td>
                    <td>
                        <div class="text-xs text-gray-700">{{ date('d M Y',strtotime($s['start'])) }} – {{ date('d M Y',strtotime($s['end'])) }}</div>
                        <div class="text-xs text-gray-400">{{ $weeks }} weeks</div>
                    </td>
                    <td>
                        <div class="flex flex-wrap gap-1">
                            @foreach($s['subjects'] as $sub)
                            <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-1.5 py-0.5 rounded font-mono">{{ $sub }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $sc }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $dot }} inline-block"></span>
                            {{ $s['status'] }}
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
<div id="modal-add" data-modal style="display:none;" class="modal"><div class="modal-box modal-box-lg">
    <div class="flex items-center gap-2.5 mb-5"><div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center text-lg">📅</div><h2 class="text-base font-bold text-indigo-950 m-0">New Semester</h2></div>
    <div class="grid gap-3.5">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Department <span class="text-red-500">*</span></label><select class="form-select"><option>Computer Science</option><option>Mathematics</option><option>Physics</option><option>Data Science</option></select></div>
            <div><label class="form-label">Course <span class="text-red-500">*</span></label><select class="form-select"><option>Bachelor of Computer Science (BCS)</option><option>Diploma in Computer Science (DCS)</option><option>Bachelor of Mathematics (BMATH)</option></select></div>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div><label class="form-label">Year <span class="text-red-500">*</span></label><input class="form-input" type="number" value="2025"></div>
            <div><label class="form-label">Semester No. <span class="text-red-500">*</span></label><select class="form-select"><option>1</option><option>2</option><option>3</option></select></div>
            <div><label class="form-label">Status</label><select class="form-select"><option>Upcoming</option><option>Active</option><option>Completed</option></select></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Start Date <span class="text-red-500">*</span></label><input class="form-input" type="date"></div>
            <div><label class="form-label">End Date <span class="text-red-500">*</span></label><input class="form-input" type="date"></div>
        </div>
        <div>
            <label class="form-label">Subjects / Modules <span class="text-red-500">*</span></label>
            <div class="border border-gray-300 rounded-lg p-3 flex flex-wrap gap-2.5 bg-gray-50">
                @foreach(['CS101 – Intro to Programming','CS201 – Data Structures','CS301 – Database Systems','CS401 – Software Engineering','MATH101 – Calculus I','PHY101 – Physics Fundamentals'] as $sub)
                <label class="flex items-center gap-1.5 text-xs cursor-pointer bg-white px-2.5 py-1.5 rounded border border-gray-200">
                    <input type="checkbox"> {{ $sub }}
                </label>
                @endforeach
            </div>
            <div class="text-xs text-gray-400 mt-1">Select subjects offered in this semester.</div>
        </div>
    </div>
    <div class="flex justify-end gap-2.5 mt-6"><button class="btn btn-secondary" onclick="closeModal()">Cancel</button><button class="btn btn-primary">Create Semester</button></div>
</div></div>
{{-- Edit --}}
<div id="modal-edit" data-modal style="display:none;" class="modal"><div class="modal-box modal-box-lg">
    <div class="flex items-center gap-2.5 mb-5"><div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center text-lg">✏️</div><h2 class="text-base font-bold text-indigo-950 m-0">Edit Semester</h2></div>
    <div class="grid gap-3.5">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Department</label><select class="form-select"><option selected>Computer Science</option><option>Mathematics</option></select></div>
            <div><label class="form-label">Course</label><select class="form-select"><option selected>Bachelor of Computer Science (BCS)</option></select></div>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div><label class="form-label">Year</label><input class="form-input" type="number" value="2025"></div>
            <div><label class="form-label">Semester No.</label><select class="form-select"><option selected>1</option><option>2</option></select></div>
            <div><label class="form-label">Status</label><select class="form-select"><option selected>Active</option><option>Upcoming</option><option>Completed</option></select></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Start Date</label><input class="form-input" type="date" value="2025-01-13"></div>
            <div><label class="form-label">End Date</label><input class="form-input" type="date" value="2025-05-09"></div>
        </div>
        <div>
            <label class="form-label">Subjects / Modules</label>
            <div class="border border-gray-300 rounded-lg p-3 flex flex-wrap gap-2.5 bg-gray-50">
                @foreach(['CS101 – Intro to Programming','CS201 – Data Structures','CS301 – Database Systems','CS401 – Software Engineering'] as $i=>$sub)
                <label class="flex items-center gap-1.5 text-xs cursor-pointer bg-white px-2.5 py-1.5 rounded border border-gray-200">
                    <input type="checkbox" {{ $i<3?'checked':'' }}> {{ $sub }}
                </label>
                @endforeach
            </div>
        </div>
    </div>
    <div class="flex justify-end gap-2.5 mt-6"><button class="btn btn-secondary" onclick="closeModal()">Cancel</button><button class="btn btn-primary">Save Changes</button></div>
</div></div>
@endsection
