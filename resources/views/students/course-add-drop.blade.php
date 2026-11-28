@extends('layouts.academic')
@section('title', 'Course Add Drop')
@section('heading', 'Course Add Drop')

@section('content')
<div class="grid grid-cols-2 gap-5">
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-emerald-600 mb-4">➕ Add Course</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Student</label><select class="form-select"><option>Alex Johnson (STU-001)</option></select></div>
        <div><label class="form-label">Course to Add</label><select class="form-select"><option>CS401 - AI Fundamentals</option><option>CS402 - Cloud Computing</option></select></div>
        <div><label class="form-label">Reason</label><textarea class="form-input" rows="3" placeholder="Reason for adding..."></textarea></div>
        <button class="btn btn-primary">Add Course</button>
    </div>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-red-500 mb-4">➖ Drop Course</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Student</label><select class="form-select"><option>Alex Johnson (STU-001)</option></select></div>
        <div><label class="form-label">Course to Drop</label><select class="form-select"><option>CS201 - Data Structures</option><option>MATH202 - Calculus II</option></select></div>
        <div><label class="form-label">Reason</label><textarea class="form-input" rows="3" placeholder="Reason for dropping..."></textarea></div>
        <button class="btn btn-danger">Drop Course</button>
    </div>
</div>
</div>
@php
$history = [
    ['student'=>'Alex Johnson','action'=>'Add','course'=>'CS401 - AI Fundamentals','date'=>'Jul 10, 2025','status'=>'Approved'],
    ['student'=>'Sara Ahmed',  'action'=>'Drop','course'=>'MATH202 - Calculus II', 'date'=>'Jul 11, 2025','status'=>'Pending'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mt-5">
    <div class="px-5 py-3.5 border-b border-gray-100 text-sm font-bold text-slate-800">Recent Requests</div>
    <table>
        <thead><tr><th>Student</th><th>Action</th><th>Course</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($history as $h)
        <tr>
            <td class="px-5 py-3 font-semibold">{{$h['student']}}</td>
            <td class="px-5 py-3">
                @if($h['action']==='Add')
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">{{$h['action']}}</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">{{$h['action']}}</span>
                @endif
            </td>
            <td class="px-5 py-3 text-gray-500 text-sm">{{$h['course']}}</td>
            <td class="px-5 py-3 text-gray-500 text-sm">{{$h['date']}}</td>
            <td class="px-5 py-3">
                @if($h['status']==='Approved')
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">{{$h['status']}}</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">{{$h['status']}}</span>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
