@extends('layouts.academic')
@section('title', 'Hourly Attendances')
@section('heading', 'Hourly Attendances')
@section('content')
@php
$records = [
    ['id'=>'STF-001','name'=>'Dr. Mitchell',  'date'=>'Jul 15','slot'=>'08:00-09:00','subject'=>'CS201','room'=>'Room 101','status'=>'Present'],
    ['id'=>'STF-001','name'=>'Dr. Mitchell',  'date'=>'Jul 15','slot'=>'09:00-10:00','subject'=>'CS201','room'=>'Room 101','status'=>'Present'],
    ['id'=>'STF-002','name'=>'Prof. Okafor',  'date'=>'Jul 15','slot'=>'10:00-11:00','subject'=>'MATH202','room'=>'Hall B','status'=>'Present'],
    ['id'=>'STF-003','name'=>'Dr. Nair',      'date'=>'Jul 15','slot'=>'14:00-15:00','subject'=>'PHY101','room'=>'Lab 1','status'=>'Absent'],
    ['id'=>'STF-004','name'=>'Dr. Yusuf',     'date'=>'Jul 15','slot'=>'10:00-11:00','subject'=>'CS301','room'=>'Room 102','status'=>'Present'],
];
@endphp
<div class="flex gap-2.5 mb-4">
    <input type="date" class="form-input w-44" value="2025-07-15">
    <select class="form-select w-48"><option>All Staff</option></select>
    <button class="btn btn-primary">Filter</button>
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Staff ID</th><th>Staff Member</th><th>Date</th><th>Time Slot</th><th>Subject</th><th>Room</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($records as $r)
        <tr>
            <td class="font-bold text-blue-600">{{$r['id']}}</td>
            <td class="font-semibold">{{$r['name']}}</td>
            <td class="text-gray-500">{{$r['date']}}</td>
            <td class="font-semibold text-gray-900">{{$r['slot']}}</td>
            <td><span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-xs font-bold">{{$r['subject']}}</span></td>
            <td class="text-gray-500">{{$r['room']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $r['status']==='Present' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{$r['status']}}</span></td>
            <td class="row-action-cell"><x-row-action icon="edit" label="Edit" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
