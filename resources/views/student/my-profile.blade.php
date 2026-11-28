@extends('layouts.academic')
@section('title', 'My Profile')
@section('heading', 'My Profile')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
    <button onclick="openModal('modal-edit-profile')" class="btn btn-primary">✏ Edit Profile</button>
@endsection
@section('content')
@php
$student=['name'=>'Alex Johnson','id'=>'STU-2025-0042','course'=>'Bachelor of Computer Science','dept'=>'Computer Science','semester'=>'Semester 3','batch'=>'2023–2026','gpa'=>'3.72','avatar'=>'AJ','email'=>'alex.johnson@university.edu','phone'=>'+1 (555) 012-3456','dob'=>'March 14, 2003','gender'=>'Male','blood'=>'O+','address'=>'42 Maple Street, Springfield, IL 62701','joined'=>'Sep 01, 2023','advisor'=>'Dr. Mitchell','section'=>'Section A','status'=>'Active','credits'=>72];
$guardian=['name'=>'Robert Johnson','relation'=>'Father','phone'=>'+1 (555) 098-7654','email'=>'robert.johnson@email.com','occupation'=>'Engineer'];
$subjects=[
    ['name'=>'Data Structures',     'code'=>'CS201',  'attendance'=>88,'grade'=>'A-'],
    ['name'=>'Calculus II',         'code'=>'MATH202','attendance'=>92,'grade'=>'B+'],
    ['name'=>'Physics Lab',         'code'=>'PHY101', 'attendance'=>75,'grade'=>'B'],
    ['name'=>'Database Systems',    'code'=>'CS301',  'attendance'=>95,'grade'=>'A'],
    ['name'=>'Software Engineering','code'=>'CS302',  'attendance'=>80,'grade'=>'B+'],
];
@endphp

{{-- Profile Banner --}}
<div class="bg-blue-900 rounded-xl p-6 mb-6 flex items-center gap-5">
    <div class="w-20 h-20 rounded-full bg-indigo-100 flex items-center justify-center text-2xl font-bold text-indigo-600 flex-shrink-0 border-4 border-white/20">{{$student['avatar']}}</div>
    <div class="flex-1">
        <div class="text-xl font-bold text-white">{{$student['name']}}</div>
        <div class="text-xs text-blue-200 mt-1">{{$student['id']}} · {{$student['course']}}</div>
        <div class="flex gap-2 mt-2 flex-wrap">
            @foreach([['🏛',$student['dept']],['📅',$student['semester']],['🎓',$student['batch']]] as $tag)
            <span class="text-xs font-semibold px-2.5 py-1 bg-white/10 text-blue-100 rounded-full">{{$tag[0]}} {{$tag[1]}}</span>
            @endforeach
        </div>
    </div>
    <x-stat-card :value="$student['gpa']" label="CGPA" :compact="true" />
</div>

<div class="grid grid-cols-3 gap-5">
    {{-- Personal Info --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-sm font-bold text-gray-900 mb-4">👤 Personal Information</div>
        <div class="flex flex-col gap-3">
            @foreach([['Email',$student['email']],['Phone',$student['phone']],['Date of Birth',$student['dob']],['Gender',$student['gender']],['Blood Group',$student['blood']],['Address',$student['address']]] as $r)
            <div class="flex flex-col gap-0.5">
                <span class="text-xs text-gray-400">{{$r[0]}}</span>
                <span class="text-sm font-medium text-gray-900">{{$r[1]}}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Academic Info --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-sm font-bold text-gray-900 mb-4">🎓 Academic Details</div>
        <div class="flex flex-col gap-3 mb-5">
            @foreach([['Advisor',$student['advisor']],['Section',$student['section']],['Status',$student['status']],['Credits Completed',$student['credits'].' credits'],['Joined',$student['joined']]] as $r)
            <div class="flex flex-col gap-0.5">
                <span class="text-xs text-gray-400">{{$r[0]}}</span>
                <span class="text-sm font-medium text-gray-900">{{$r[1]}}</span>
            </div>
            @endforeach
        </div>
        <div class="text-sm font-bold text-gray-900 mb-3">👨‍👩‍👦 Guardian</div>
        <div class="flex flex-col gap-2">
            @foreach([['Name',$guardian['name']],['Relation',$guardian['relation']],['Phone',$guardian['phone']]] as $r)
            <div class="flex flex-col gap-0.5">
                <span class="text-xs text-gray-400">{{$r[0]}}</span>
                <span class="text-sm font-medium text-gray-900">{{$r[1]}}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Subject Grades --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200"><span class="text-sm font-bold text-gray-900">📊 Current Subjects</span></div>
        <div class="divide-y divide-gray-100">
            @foreach($subjects as $s)
            @php $att=$s['attendance']; $bar=$att>=85?'bg-green-500':($att>=75?'bg-amber-400':'bg-red-500'); @endphp
            <div class="px-5 py-3">
                <div class="flex items-center justify-between mb-1.5">
                    <div>
                        <div class="font-semibold text-gray-900 text-xs">{{$s['name']}}</div>
                        <div class="text-xs text-gray-400">{{$s['code']}}</div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">{{$s['grade']}}</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="{{$bar}} h-full rounded-full" style="width:{{$att}}%"></div></div>
                    <span class="text-xs text-gray-500">{{$att}}%</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div id="modal-edit-profile" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box">
        <div class="modal-header"><span>Edit Profile</span><button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button></div>
        <div class="modal-body grid grid-cols-2 gap-3">
            <div><label class="form-label">Phone</label><input class="form-input" value="{{$student['phone']}}"></div>
            <div><label class="form-label">Blood Group</label><input class="form-input" value="{{$student['blood']}}"></div>
            <div class="col-span-2"><label class="form-label">Address</label><textarea class="form-input" rows="2">{{$student['address']}}</textarea></div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Save Changes</button>
        </div>
    </div>
</div>
@endsection
