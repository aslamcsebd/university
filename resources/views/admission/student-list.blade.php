@extends('layouts.academic')
@section('title', 'Student List')
@section('heading', 'Student List')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Student</a>
@endsection
@section('content')
@php
$students = [
    ['id'=>'STU-001','name'=>'Alex Johnson', 'course'=>'B.Sc CS',     'semester'=>'Sem 3','batch'=>'2023-26','status'=>'Active'],
    ['id'=>'STU-002','name'=>'Sara Ahmed',   'course'=>'B.A English', 'semester'=>'Sem 1','batch'=>'2025-28','status'=>'Active'],
    ['id'=>'STU-003','name'=>'Ravi Kumar',   'course'=>'B.Com',       'semester'=>'Sem 5','batch'=>'2022-25','status'=>'Active'],
    ['id'=>'STU-004','name'=>'Emily Clark',  'course'=>'B.Sc Physics','semester'=>'Sem 2','batch'=>'2024-27','status'=>'Inactive'],
    ['id'=>'STU-005','name'=>'Omar Hassan',  'course'=>'B.E Civil',   'semester'=>'Sem 4','batch'=>'2023-26','status'=>'Active'],
    ['id'=>'STU-006','name'=>'Priya Sharma', 'course'=>'B.Sc Math',   'semester'=>'Sem 6','batch'=>'2022-25','status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex gap-3">
        <input placeholder="Search students..." class="form-input flex-1">
        <select class="form-select" style="width:160px;"><option>All Courses</option></select>
    </div>
    <table>
        <thead><tr><th>ID</th><th>Student</th><th>Course</th><th>Semester</th><th>Batch</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($students as $s)
        <tr>
            <td class="font-bold text-blue-600">{{$s['id']}}</td>
            <td class="font-semibold text-gray-900">{{$s['name']}}</td>
            <td class="text-gray-500">{{$s['course']}}</td>
            <td class="text-gray-500">{{$s['semester']}}</td>
            <td class="text-gray-500">{{$s['batch']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $s['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{$s['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="view" label="View" href="#" /><x-row-action icon="edit" label="Edit" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
