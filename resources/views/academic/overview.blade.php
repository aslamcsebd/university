@extends('layouts.academic')
@section('title', 'Academic Overview')
@section('heading', 'Academic Overview')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
    <a href="#" class="inline-flex items-center gap-2 px-3 py-1.5 border border-blue-500 text-blue-600 rounded-lg text-xs font-semibold hover:bg-blue-50">⬇ CSV</a>
    <a href="#" class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-semibold hover:bg-blue-700">⬇ PDF</a>
@endsection
@section('content')
@php
$staffList = [
    ['name'=>'Dr. Sarah Mitchell', 'dept'=>'Computer Science',    'slots'=>12,'hours'=>24,'subjects'=>2,'status'=>'Active'],
    ['name'=>'Prof. James Okafor', 'dept'=>'Mathematics',         'slots'=>8, 'hours'=>16,'subjects'=>2,'status'=>'Active'],
    ['name'=>'Dr. Priya Nair',     'dept'=>'Physics',             'slots'=>10,'hours'=>20,'subjects'=>1,'status'=>'Active'],
    ['name'=>'Dr. Amina Yusuf',    'dept'=>'Data Science',        'slots'=>6, 'hours'=>12,'subjects'=>1,'status'=>'Active'],
    ['name'=>'Mr. Tom Hargreaves', 'dept'=>'Software Engineering','slots'=>0, 'hours'=>0, 'subjects'=>0,'status'=>'Inactive'],
];
$semesters = [
    ['name'=>'Sem 1 2025','course'=>'Bachelor of CS',    'dept'=>'Computer Science','subjects'=>3,'slots'=>14,'progress'=>65,'status'=>'Active'],
    ['name'=>'Sem 1 2025','course'=>'Bachelor of Maths', 'dept'=>'Mathematics',     'subjects'=>2,'slots'=>8, 'progress'=>65,'status'=>'Active'],
    ['name'=>'Sem 1 2025','course'=>'Bachelor of Physics','dept'=>'Physics',        'subjects'=>2,'slots'=>10,'progress'=>65,'status'=>'Active'],
    ['name'=>'Sem 1 2025','course'=>'Master of DS',      'dept'=>'Data Science',    'subjects'=>1,'slots'=>6, 'progress'=>65,'status'=>'Active'],
    ['name'=>'Sem 2 2025','course'=>'Bachelor of CS',    'dept'=>'Computer Science','subjects'=>1,'slots'=>0, 'progress'=>0, 'status'=>'Upcoming'],
];
$rooms = [
    ['name'=>'Lecture Hall A','building'=>'BLK-A','capacity'=>120,'status'=>'Available'],
    ['name'=>'Lecture Hall B','building'=>'BLK-A','capacity'=>80, 'status'=>'Available'],
    ['name'=>'Computer Lab 1','building'=>'BLK-B','capacity'=>40, 'status'=>'Available'],
    ['name'=>'Computer Lab 2','building'=>'BLK-B','capacity'=>40, 'status'=>'Maintenance'],
    ['name'=>'Physics Lab',   'building'=>'SCI',  'capacity'=>30, 'status'=>'Available'],
    ['name'=>'Seminar Room 1','building'=>'ADM',  'capacity'=>25, 'status'=>'Available'],
];
$totalSlots=array_sum(array_column($staffList,'slots'));
$totalHours=array_sum(array_column($staffList,'hours'));
$activeStaff=count(array_filter($staffList,fn($s)=>$s['status']==='Active'));
$availRooms=count(array_filter($rooms,fn($r)=>$r['status']==='Available'));
@endphp
<div class="grid grid-cols-5 gap-4 mb-6">
    @foreach([['Active Semesters',4,'📅'],['Total Slots',$totalSlots,'🗓'],['Total Hours',$totalHours,'⏱'],['Active Staff',$activeStaff,'👩‍🏫'],['Available Rooms',$availRooms,'🏫']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="grid grid-cols-2 gap-5 mb-5">
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">👩‍🏫 Staff Workload</span></div>
        <table>
            <thead><tr><th>Name</th><th>Department</th><th class="text-center">Slots</th><th class="text-center">Hours</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($staffList as $s)
            <tr>
                <td class="font-semibold text-gray-900 text-sm">{{$s['name']}}</td>
                <td class="text-gray-500 text-xs">{{$s['dept']}}</td>
                <td class="text-center font-bold text-gray-900">{{$s['slots']}}</td>
                <td class="text-center font-bold text-gray-900">{{$s['hours']}}</td>
                <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $s['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{$s['status']}}</span></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📅 Semester Summary</span></div>
        <table>
            <thead><tr><th>Course</th><th>Dept</th><th class="text-center">Subjects</th><th class="text-center">Progress</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($semesters as $sem)
            @php $bar=$sem['status']==='Active'?'bg-blue-500':'bg-gray-300'; @endphp
            <tr>
                <td class="font-semibold text-gray-900 text-xs">{{$sem['course']}}</td>
                <td class="text-gray-500 text-xs">{{$sem['dept']}}</td>
                <td class="text-center font-bold text-gray-900">{{$sem['subjects']}}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="{{ $bar }} h-full rounded-full" style="width:{{$sem['progress']}}%"></div></div>
                        <span class="text-xs text-gray-500">{{$sem['progress']}}%</span>
                    </div>
                </td>
                <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $sem['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">{{$sem['status']}}</span></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">🏫 Room Status</span></div>
    <table>
        <thead><tr><th>Room</th><th>Building</th><th class="text-center">Capacity</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($rooms as $r)
        <tr>
            <td class="font-semibold text-gray-900">{{$r['name']}}</td>
            <td class="text-gray-500">{{$r['building']}}</td>
            <td class="text-center font-bold text-gray-900">{{$r['capacity']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $r['status']==='Available' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{$r['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
