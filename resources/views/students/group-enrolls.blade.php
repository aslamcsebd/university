@extends('layouts.academic')
@section('title', 'Group Enrolls')
@section('heading', 'Group Enrolls')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-6 max-w-2xl mb-5">
    <div class="text-sm font-bold text-slate-800 mb-4">👥 Group Enrollment Filter</div>
    <div class="grid grid-cols-3 gap-4 mb-4">
        <div><label class="form-label">Course</label><select class="form-select"><option>B.Sc Computer Science</option></select></div>
        <div><label class="form-label">Semester</label><select class="form-select"><option>Semester 1</option></select></div>
        <div><label class="form-label">Batch</label><input class="form-input" value="2025-2028"></div>
    </div>
    <button class="btn btn-primary">Load Students</button>
</div>
@php
$students = [
    ['id'=>'STU-010','name'=>'John Doe',    'email'=>'john@example.com'],
    ['id'=>'STU-011','name'=>'Jane Smith',  'email'=>'jane@example.com'],
    ['id'=>'STU-012','name'=>'Ali Hassan',  'email'=>'ali@example.com'],
    ['id'=>'STU-013','name'=>'Mia Wong',    'email'=>'mia@example.com'],
    ['id'=>'STU-014','name'=>'Leo Martin',  'email'=>'leo@example.com'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
        <div class="text-sm font-bold text-slate-800">5 students found</div>
        <button class="btn btn-primary btn-sm">Enroll All Selected</button>
    </div>
    <table>
        <thead><tr><th><input type="checkbox"></th><th>ID</th><th>Student</th><th>Email</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($students as $s)
        <tr>
            <td class="px-5 py-3"><input type="checkbox" checked></td>
            <td class="px-5 py-3 font-bold text-blue-600">{{$s['id']}}</td>
            <td class="px-5 py-3 font-semibold">{{$s['name']}}</td>
            <td class="px-5 py-3 text-gray-500 text-sm">{{$s['email']}}</td>
            <td class="px-5 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Not Enrolled</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
