@extends('layouts.academic')
@section('title', 'Manage Classes')
@section('heading', 'Manage Classes')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Class</a>
@endsection
@section('content')
@php
$classes = [
    ['id'=>'CLS-001','subject'=>'Data Structures','code'=>'CS201',  'staff'=>'Dr. Mitchell',  'room'=>'Room 101','day'=>'Monday',   'time'=>'09:00-11:00','section'=>'Sec A','status'=>'Active'],
    ['id'=>'CLS-002','subject'=>'Calculus II',    'code'=>'MATH202','staff'=>'Prof. Okafor',  'room'=>'Hall B',  'day'=>'Tuesday',  'time'=>'11:00-12:00','section'=>'Sec A','status'=>'Active'],
    ['id'=>'CLS-003','subject'=>'Physics Lab',    'code'=>'PHY101', 'staff'=>'Dr. Nair',      'room'=>'Lab 1',   'day'=>'Wednesday','time'=>'14:00-16:00','section'=>'Sec B','status'=>'Active'],
    ['id'=>'CLS-004','subject'=>'Database Systems','code'=>'CS301', 'staff'=>'Dr. Yusuf',     'room'=>'Room 102','day'=>'Thursday', 'time'=>'10:00-11:00','section'=>'Sec A','status'=>'Cancelled'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex gap-3">
        <select class="form-select" style="width:160px;"><option>All Days</option></select>
        <select class="form-select" style="width:160px;"><option>All Sections</option></select>
        <input placeholder="Search..." class="form-input" style="max-width:200px;">
    </div>
    <table>
        <thead><tr><th>ID</th><th>Subject</th><th>Staff</th><th>Room</th><th>Day</th><th>Time</th><th>Section</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($classes as $c)
        <tr>
            <td class="font-bold text-blue-600">{{$c['id']}}</td>
            <td><div class="font-semibold text-gray-900">{{$c['subject']}}</div><div class="text-xs text-gray-400">{{$c['code']}}</div></td>
            <td class="text-gray-500 text-xs">{{$c['staff']}}</td>
            <td class="text-gray-500">{{$c['room']}}</td>
            <td class="text-gray-500">{{$c['day']}}</td>
            <td class="font-semibold text-gray-900">{{$c['time']}}</td>
            <td class="text-gray-500">{{$c['section']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $c['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$c['status']}}</span></td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
