@extends('layouts.academic')
@section('title', 'Enroll Courses')
@section('heading', 'Enroll Courses')
@section('content')
<div class="grid grid-cols-3 gap-5">
<div class="bg-white rounded-xl border border-gray-200 p-6 h-fit">
    <div class="text-sm font-bold text-gray-900 mb-4">🔍 Filter</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Program</label><select class="form-select"><option>B.Sc Computer Science</option></select></div>
        <div><label class="form-label">Semester</label><select class="form-select"><option>Semester 1</option><option>Semester 2</option></select></div>
        <div><label class="form-label">Session</label><select class="form-select"><option>2024-2025</option></select></div>
        <button class="btn btn-primary">Load Courses</button>
    </div>
</div>
<div class="col-span-2">
@php
$courses = [
    ['code'=>'CS101','name'=>'Introduction to Programming','credits'=>3,'staff'=>'Dr. Mitchell','enrolled'=>38,'capacity'=>40,'status'=>'Open'],
    ['code'=>'CS102','name'=>'Discrete Mathematics',       'credits'=>3,'staff'=>'Prof. Okafor', 'enrolled'=>40,'capacity'=>40,'status'=>'Full'],
    ['code'=>'CS103','name'=>'Digital Logic Design',       'credits'=>3,'staff'=>'Dr. Nair',     'enrolled'=>35,'capacity'=>40,'status'=>'Open'],
    ['code'=>'MATH101','name'=>'Calculus I',               'credits'=>3,'staff'=>'Prof. Chen',   'enrolled'=>39,'capacity'=>40,'status'=>'Open'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-100 font-semibold text-gray-900 text-sm">Available Courses — Semester 1</div>
    <table>
        <thead><tr><th>Code</th><th>Course Name</th><th>Credits</th><th>Staff</th><th>Enrolled</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($courses as $c)
        <tr>
            <td class="font-bold text-blue-600">{{$c['code']}}</td>
            <td class="font-semibold text-gray-900">{{$c['name']}}</td>
            <td class="text-center text-gray-700">{{$c['credits']}}</td>
            <td class="text-gray-500 text-xs">{{$c['staff']}}</td>
            <td class="text-center text-gray-700">{{$c['enrolled']}}/{{$c['capacity']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $c['status']==='Open' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$c['status']}}</span></td>
            <td class="row-action-cell">@if($c['status']==='Open')<x-row-action icon="add" label="Enroll" show-label href="#" />@else<span class="text-xs text-gray-400">Full</span>@endif</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
</div>
</div>
@endsection
