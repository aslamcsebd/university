@extends('layouts.academic')
@section('title', 'Mark Entry')
@section('heading', 'Mark Entry')
@section('content')
@php
$students = [
    ['id'=>'STU-101','name'=>'Alice Johnson','mid'=>72,'assign'=>18,'attend'=>15],
    ['id'=>'STU-102','name'=>'Bob Smith',    'mid'=>65,'assign'=>16,'attend'=>14],
    ['id'=>'STU-103','name'=>'Carol White',  'mid'=>80,'assign'=>19,'attend'=>15],
    ['id'=>'STU-104','name'=>'David Brown',  'mid'=>55,'assign'=>14,'attend'=>12],
    ['id'=>'STU-105','name'=>'Eva Green',    'mid'=>78,'assign'=>17,'attend'=>15],
];
@endphp
<div class="grid gap-4" style="grid-template-columns:280px 1fr;">
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex flex-col gap-4 self-start">
        <div class="text-sm font-bold text-gray-900">🔍 Select Class</div>
        <div><label class="form-label">Subject</label><select class="form-select"><option>Data Structures (CS201)</option><option>Database Systems (CS301)</option><option>Algorithms (CS401)</option></select></div>
        <div><label class="form-label">Exam Type</label><select class="form-select"><option>Mid-Term</option><option>Final</option><option>Quiz</option><option>Assignment</option></select></div>
        <div><label class="form-label">Section</label><select class="form-select"><option>Section A</option><option>Section B</option><option>Section C</option></select></div>
        <button class="btn btn-primary w-full">Load Students</button>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between">
            <div class="font-semibold text-gray-900 text-sm">📝 Data Structures — Mid-Term · Section A</div>
            <div class="text-xs text-gray-500">Full Mark: 100 &nbsp;|&nbsp; Pass: 40</div>
        </div>
        <table>
            <thead><tr><th>Student ID</th><th>Student</th><th>Mid-Term <span class="font-normal text-xs">/80</span></th><th>Assignment <span class="font-normal text-xs">/20</span></th><th>Attendance <span class="font-normal text-xs">/15</span></th><th>Total</th></tr></thead>
            <tbody>
            @foreach($students as $s)
            @php $total=$s['mid']+$s['assign']+$s['attend']; $grade=$total>=90?'A+':($total>=80?'A':($total>=70?'B+':($total>=60?'B':($total>=50?'C':'F')))); @endphp
            <tr>
                <td class="font-bold text-blue-600">{{$s['id']}}</td>
                <td class="font-semibold text-gray-900">{{$s['name']}}</td>
                <td><input type="number" value="{{$s['mid']}}" min="0" max="80" class="w-16 text-center border border-gray-300 rounded px-2 py-1 text-sm"></td>
                <td><input type="number" value="{{$s['assign']}}" min="0" max="20" class="w-16 text-center border border-gray-300 rounded px-2 py-1 text-sm"></td>
                <td><input type="number" value="{{$s['attend']}}" min="0" max="15" class="w-16 text-center border border-gray-300 rounded px-2 py-1 text-sm"></td>
                <td>
                    <span class="text-sm font-bold {{ $total>=60 ? 'text-green-600' : 'text-red-500' }}">{{$total}}</span>
                    <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs font-semibold {{ $total>=60 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$grade}}</span>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100 flex justify-end gap-3">
            <button class="btn btn-secondary">Save Draft</button>
            <button class="btn btn-primary">Submit Marks</button>
        </div>
    </div>
</div>
@endsection
