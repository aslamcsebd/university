@extends('layouts.academic')
@section('title', 'Daily Attendances')
@section('heading', 'Daily Attendances')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Mark Attendance</a>
@endsection
@section('content')
@php
$staff = [
    ['id'=>'STF-001','name'=>'Dr. Mitchell',  'in'=>'08:02 AM','out'=>'05:10 PM','hours'=>'9h 8m', 'status'=>'Present'],
    ['id'=>'STF-002','name'=>'Prof. Okafor',  'in'=>'08:15 AM','out'=>'05:00 PM','hours'=>'8h 45m','status'=>'Present'],
    ['id'=>'STF-003','name'=>'Dr. Nair',      'in'=>'—',       'out'=>'—',       'hours'=>'—',     'status'=>'Absent'],
    ['id'=>'STF-004','name'=>'Dr. Yusuf',     'in'=>'09:05 AM','out'=>'05:00 PM','hours'=>'7h 55m','status'=>'Late'],
    ['id'=>'STF-005','name'=>'Mr. Hargreaves','in'=>'—',       'out'=>'—',       'hours'=>'—',     'status'=>'Leave'],
];
@endphp
<div class="flex gap-2.5 mb-4 items-center">
    <input type="date" class="form-input w-44" value="2025-07-15">
    <select class="form-select w-48"><option>All Departments</option></select>
    <button class="btn btn-primary">Filter</button>
</div>
<div class="grid grid-cols-4 gap-4 mb-6">
    <x-stat-card value="3" label="Present" symbol="✅" accent="text-gray-900" />
    <x-stat-card value="1" label="Absent" symbol="❌" accent="text-gray-900" />
    <x-stat-card value="1" label="Late" symbol="⏰" accent="text-gray-900" />
    <x-stat-card value="1" label="On Leave" symbol="🏖️" accent="text-gray-900" />
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Name</th><th>Check In</th><th>Check Out</th><th>Hours</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($staff as $s)
        @php $colors=['Present'=>['bg-green-100 text-green-800'],'Absent'=>['bg-red-100 text-red-800'],'Late'=>['bg-amber-100 text-amber-800'],'Leave'=>['bg-violet-100 text-violet-800']]; $c=$colors[$s['status']][0]; @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$s['id']}}</td>
            <td class="font-semibold">{{$s['name']}}</td>
            <td class="text-gray-500">{{$s['in']}}</td>
            <td class="text-gray-500">{{$s['out']}}</td>
            <td class="font-semibold">{{$s['hours']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{$c}}">{{$s['status']}}</span></td>
            <td class="row-action-cell"><x-row-action icon="edit" label="Edit" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
