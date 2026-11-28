@extends('layouts.academic')
@section('title', 'Courses — Web')
@section('heading', 'Courses — Web Content')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Course</a>
@endsection
@section('content')
@php
$courses = [
    ['id'=>1,'name'=>'B.Sc Computer Science','duration'=>'3 Years','seats'=>60,'fee'=>'$1,200/sem','status'=>'Active'],
    ['id'=>2,'name'=>'B.Com',               'duration'=>'3 Years','seats'=>80,'fee'=>'$900/sem',  'status'=>'Active'],
    ['id'=>3,'name'=>'MBA',                  'duration'=>'2 Years','seats'=>40,'fee'=>'$2,500/sem','status'=>'Active'],
    ['id'=>4,'name'=>'B.A English',          'duration'=>'3 Years','seats'=>50,'fee'=>'$800/sem',  'status'=>'Active'],
    ['id'=>5,'name'=>'M.Sc Computer Science','duration'=>'2 Years','seats'=>30,'fee'=>'$1,800/sem','status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Course Name</th><th>Duration</th><th>Seats</th><th>Fee</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($courses as $c)
        <tr>
            <td class="text-gray-400">{{$c['id']}}</td>
            <td class="font-bold text-gray-900">{{$c['name']}}</td>
            <td class="text-gray-500">{{$c['duration']}}</td>
            <td class="text-center font-bold text-gray-900">{{$c['seats']}}</td>
            <td class="font-bold text-blue-600">{{$c['fee']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">{{$c['status']}}</span></td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
