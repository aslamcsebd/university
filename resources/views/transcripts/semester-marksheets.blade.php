@extends('layouts.academic')
@section('title', 'Semester Marksheets')
@section('heading', 'Semester Marksheets')
@section('content')
@php
$marksheets = [
    ['id'=>'STU-101','name'=>'Alice Johnson','course'=>'B.Sc CS','semester'=>'Sem 3','gpa'=>'3.8','grade'=>'A', 'status'=>'Published'],
    ['id'=>'STU-102','name'=>'Bob Smith',    'course'=>'B.Com',  'semester'=>'Sem 1','gpa'=>'3.2','grade'=>'B', 'status'=>'Published'],
    ['id'=>'STU-103','name'=>'Carol White',  'course'=>'B.Sc CS','semester'=>'Sem 5','gpa'=>'3.9','grade'=>'A+','status'=>'Published'],
    ['id'=>'STU-104','name'=>'David Brown',  'course'=>'MBA',    'semester'=>'Sem 2','gpa'=>'2.8','grade'=>'C', 'status'=>'Draft'],
    ['id'=>'STU-105','name'=>'Eva Green',    'course'=>'B.A Eng','semester'=>'Sem 4','gpa'=>'3.5','grade'=>'B+','status'=>'Published'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Student ID</th><th>Student</th><th>Course</th><th>Semester</th><th>GPA</th><th>Grade</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($marksheets as $m)
        <tr>
            <td class="font-bold text-blue-600">{{$m['id']}}</td>
            <td class="font-semibold text-gray-900">{{$m['name']}}</td>
            <td class="text-gray-500">{{$m['course']}}</td>
            <td class="text-gray-500">{{$m['semester']}}</td>
            <td class="font-bold text-blue-600">{{$m['gpa']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$m['grade']}}</span></td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $m['status']==='Published' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{$m['status']}}</span></td>
            <td class="row-action-cell"><x-row-action icon="print" label="Print" show-label href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
