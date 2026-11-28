@extends('layouts.academic')
@section('title', 'Course Mark Ledger')
@section('heading', 'Course Mark Ledger')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">⬇ Export</a>
@endsection
@section('content')
@php
$students = [
    ['id'=>'STU-001','name'=>'Alex Johnson','mid'=>78,'assignment'=>18,'quiz'=>14,'final'=>72,'total'=>182],
    ['id'=>'STU-002','name'=>'Sara Ahmed',  'mid'=>85,'assignment'=>20,'quiz'=>16,'final'=>80,'total'=>201],
    ['id'=>'STU-003','name'=>'Ravi Kumar',  'mid'=>62,'assignment'=>14,'quiz'=>10,'final'=>58,'total'=>144],
    ['id'=>'STU-004','name'=>'Emily Clark', 'mid'=>91,'assignment'=>19,'quiz'=>17,'final'=>88,'total'=>215],
    ['id'=>'STU-005','name'=>'Omar Hassan', 'mid'=>55,'assignment'=>12,'quiz'=>9, 'final'=>50,'total'=>126],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex gap-3">
        <select class="form-select" style="width:220px;"><option>CS201 — Data Structures</option></select>
        <select class="form-select" style="width:160px;"><option>Semester 3</option></select>
    </div>
    <div class="px-5 py-2.5 bg-gray-50 border-b border-gray-100 flex gap-5 text-xs text-gray-500">
        <span>Mid-Term: <strong class="text-gray-700">100 marks</strong></span>
        <span>Assignment: <strong class="text-gray-700">20 marks</strong></span>
        <span>Quiz: <strong class="text-gray-700">20 marks</strong></span>
        <span>Final: <strong class="text-gray-700">100 marks</strong></span>
        <span>Total: <strong class="text-gray-700">240 marks</strong></span>
    </div>
    <table>
        <thead><tr><th>Student</th><th class="text-center">Mid-Term /100</th><th class="text-center">Assignment /20</th><th class="text-center">Quiz /20</th><th class="text-center">Final /100</th><th class="text-center">Total /240</th><th class="text-center">Grade</th></tr></thead>
        <tbody>
        @foreach($students as $s)
        @php $pct=round($s['total']/240*100); $grade=$pct>=90?'A+':($pct>=80?'A':($pct>=70?'B+':($pct>=60?'B':($pct>=50?'C':'F')))); $pass=$pct>=50; @endphp
        <tr>
            <td><div class="font-semibold text-gray-900">{{$s['name']}}</div><div class="text-xs text-gray-400">{{$s['id']}}</div></td>
            <td class="text-center font-semibold text-gray-900">{{$s['mid']}}</td>
            <td class="text-center font-semibold text-gray-900">{{$s['assignment']}}</td>
            <td class="text-center font-semibold text-gray-900">{{$s['quiz']}}</td>
            <td class="text-center font-semibold text-gray-900">{{$s['final']}}</td>
            <td class="text-center font-bold text-gray-900">{{$s['total']}}</td>
            <td class="text-center"><span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $pass ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$grade}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
