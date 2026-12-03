@extends('layouts.academic')
@section('title', 'Total Marksheets')
@section('heading', 'Total Marksheets')
@section('content')
@php
$marksheets = [
    ['id'=>'STU-101','name'=>'Alice Johnson','course'=>'B.Sc CS','semesters'=>6,'cgpa'=>'3.75','grade'=>'A', 'status'=>'Completed'],
    ['id'=>'STU-102','name'=>'Bob Smith',    'course'=>'B.Com',  'semesters'=>2,'cgpa'=>'3.10','grade'=>'B', 'status'=>'In Progress'],
    ['id'=>'STU-103','name'=>'Carol White',  'course'=>'B.Sc CS','semesters'=>6,'cgpa'=>'3.90','grade'=>'A+','status'=>'Completed'],
    ['id'=>'STU-104','name'=>'David Brown',  'course'=>'MBA',    'semesters'=>4,'cgpa'=>'2.95','grade'=>'C+','status'=>'In Progress'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Student ID</th><th>Student</th><th>Course</th><th>Semesters</th><th>CGPA</th><th>Grade</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($marksheets as $m)
        <tr>
            <td class="font-bold text-blue-600">{{$m['id']}}</td>
            <td class="font-semibold text-gray-900">{{$m['name']}}</td>
            <td class="text-gray-500">{{$m['course']}}</td>
            <td class="text-center font-bold text-gray-900">{{$m['semesters']}}</td>
            <td class="font-bold text-blue-600">{{$m['cgpa']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$m['grade']}}</span></td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $m['status']==='Completed' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{$m['status']}}</span></td>
            <td class="row-action-cell"><x-row-action icon="print" label="Print" show-label href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
