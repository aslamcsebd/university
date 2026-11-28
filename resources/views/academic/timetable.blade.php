@extends('layouts.academic')
@section('title', 'Academic Timetable')
@section('heading', 'Academic Timetable')
@section('header-actions')
    <a href="#" class="btn btn-secondary btn-sm">⬇ CSV</a>
    <a href="#" class="btn btn-secondary btn-sm">⬇ ICS</a>
    <button class="btn btn-primary" onclick="openModal('modal-add')">+ New Slot</button>
@endsection
@section('content')
@php
$slots = [
    ['id'=>1,'semester'=>'Sem 1 2025 – BCS', 'dept'=>'Computer Science','staff'=>'Dr. Sarah Mitchell','subject_code'=>'CS101',  'subject_name'=>'Introduction to Programming','building'=>'BLK-A','room'=>'Lecture Hall A','day'=>'Monday',   'start'=>'09:00','end'=>'11:00','recurrence'=>'Weekly','status'=>'Scheduled'],
    ['id'=>2,'semester'=>'Sem 1 2025 – BCS', 'dept'=>'Computer Science','staff'=>'Dr. Sarah Mitchell','subject_code'=>'CS101',  'subject_name'=>'Introduction to Programming','building'=>'BLK-A','room'=>'Lecture Hall A','day'=>'Monday',   'start'=>'09:00','end'=>'11:00','recurrence'=>'Weekly','status'=>'Scheduled'],
    ['id'=>3,'semester'=>'Sem 1 2025 – BMATH','dept'=>'Mathematics',    'staff'=>'Prof. James Okafor','subject_code'=>'MATH101','subject_name'=>'Calculus I',               'building'=>'BLK-A','room'=>'Lecture Hall B','day'=>'Tuesday',  'start'=>'10:00','end'=>'12:00','recurrence'=>'Weekly','status'=>'Scheduled'],
    ['id'=>4,'semester'=>'Sem 1 2025 – BPHY', 'dept'=>'Physics',        'staff'=>'Dr. Priya Nair',    'subject_code'=>'PHY101', 'subject_name'=>'Physics Fundamentals',      'building'=>'BLK-A','room'=>'Lecture Hall B','day'=>'Wednesday','start'=>'14:00','end'=>'16:00','recurrence'=>'Weekly','status'=>'Scheduled'],
    ['id'=>5,'semester'=>'Sem 1 2025 – MDS',  'dept'=>'Data Science',   'staff'=>'Dr. Amina Yusuf',   'subject_code'=>'DS401',  'subject_name'=>'Machine Learning',          'building'=>'BLK-B','room'=>'Computer Lab 1','day'=>'Thursday', 'start'=>'13:00','end'=>'15:00','recurrence'=>'Weekly','status'=>'Scheduled'],
    ['id'=>6,'semester'=>'Sem 1 2025 – BCS',  'dept'=>'Computer Science','staff'=>'Dr. Sarah Mitchell','subject_code'=>'CS301', 'subject_name'=>'Database Systems',          'building'=>'BLK-B','room'=>'Computer Lab 1','day'=>'Friday',   'start'=>'09:00','end'=>'11:00','recurrence'=>'Weekly','status'=>'Cancelled'],
    ['id'=>7,'semester'=>'Sem 1 2025 – BMATH','dept'=>'Mathematics',    'staff'=>'Prof. James Okafor','subject_code'=>'MATH201','subject_name'=>'Linear Algebra',            'building'=>'ADM',  'room'=>'Seminar Room 1','day'=>'Monday',   'start'=>'14:00','end'=>'16:00','recurrence'=>'Weekly','status'=>'Scheduled'],
];
$scheduled=count(array_filter($slots,fn($s)=>$s['status']==='Scheduled'));
$cancelled=count(array_filter($slots,fn($s)=>$s['status']==='Cancelled'));
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total Slots',count($slots),'🗓'],['Scheduled',$scheduled,'✅'],['Cancelled',$cancelled,'❌'],['Departments',count(array_unique(array_column($slots,'dept'))),'🏛']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between gap-3">
        <span class="font-semibold text-gray-900 text-sm">{{count($slots)}} Timetable Slots</span>
        <div class="flex gap-2">
            <select class="form-select" style="width:160px;"><option>All Departments</option><option>Computer Science</option><option>Mathematics</option><option>Physics</option></select>
            <select class="form-select" style="width:140px;"><option>All Days</option><option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option></select>
        </div>
    </div>
    <table>
        <thead><tr><th>#</th><th>Subject</th><th>Staff</th><th>Room</th><th>Day</th><th>Time</th><th>Recurrence</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($slots as $s)
        <tr>
            <td class="text-gray-400 text-xs">{{$s['id']}}</td>
            <td>
                <div class="font-semibold text-gray-900 text-xs">{{$s['subject_name']}}</div>
                <div class="text-xs text-gray-400">{{$s['subject_code']}} · {{$s['dept']}}</div>
            </td>
            <td class="text-gray-500 text-xs">{{$s['staff']}}</td>
            <td class="text-gray-500 text-xs">{{$s['room']}}, {{$s['building']}}</td>
            <td class="text-gray-500 text-xs">{{$s['day']}}</td>
            <td class="font-semibold text-gray-900 text-xs whitespace-nowrap">{{$s['start']}}–{{$s['end']}}</td>
            <td class="text-gray-500 text-xs">{{$s['recurrence']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $s['status']==='Scheduled' ? 'bg-blue-100 text-blue-700' : ($s['status']==='Cancelled' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600') }}">{{$s['status']}}</span></td>
            <td><div class="flex gap-2"><button class="btn btn-secondary btn-sm">Edit</button><button class="btn btn-danger btn-sm">Delete</button></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div id="modal-add" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box modal-box-lg">
        <div class="modal-header"><span>New Timetable Slot</span><button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button></div>
        <div class="modal-body grid grid-cols-2 gap-4">
            <div><label class="form-label">Department</label><select class="form-select"><option>Computer Science</option><option>Mathematics</option><option>Physics</option></select></div>
            <div><label class="form-label">Semester</label><select class="form-select"><option>Sem 1 2025 – BCS</option></select></div>
            <div><label class="form-label">Staff</label><select class="form-select"><option>Dr. Sarah Mitchell</option></select></div>
            <div><label class="form-label">Subject</label><select class="form-select"><option>CS101 – Introduction to Programming</option></select></div>
            <div><label class="form-label">Building</label><select class="form-select"><option>BLK-A</option><option>BLK-B</option></select></div>
            <div><label class="form-label">Room</label><select class="form-select"><option>Lecture Hall A</option><option>Lecture Hall B</option></select></div>
            <div><label class="form-label">Day</label><select class="form-select"><option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option></select></div>
            <div><label class="form-label">Start Time</label><input type="time" class="form-input" value="09:00"></div>
            <div><label class="form-label">End Time</label><input type="time" class="form-input" value="11:00"></div>
            <div><label class="form-label">Recurrence</label><select class="form-select"><option>Weekly</option><option>Bi-weekly</option><option>Once</option></select></div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Create Slot</button>
        </div>
    </div>
</div>
@endsection
