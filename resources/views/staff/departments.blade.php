@extends('layouts.academic')
@section('title', 'Departments')
@section('heading', 'Departments (HR)')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Department</a>
@endsection
@section('content')
@php
$depts = [
    ['id'=>'DPT-001','name'=>'Computer Science','head'=>'Dr. Mitchell','staff'=>6,'color'=>'text-blue-600','bg'=>'bg-blue-50'],
    ['id'=>'DPT-002','name'=>'Mathematics',     'head'=>'Prof. Okafor', 'staff'=>4,'color'=>'text-sky-600','bg'=>'bg-sky-50'],
    ['id'=>'DPT-003','name'=>'Physics',         'head'=>'Dr. Nair',     'staff'=>3,'color'=>'text-green-600','bg'=>'bg-green-50'],
    ['id'=>'DPT-004','name'=>'Civil Engineering','head'=>'Prof. Chen',  'staff'=>5,'color'=>'text-amber-500','bg'=>'bg-amber-50'],
    ['id'=>'DPT-005','name'=>'Administration',  'head'=>'Mr. Adams',    'staff'=>4,'color'=>'text-violet-600','bg'=>'bg-violet-50'],
];
@endphp
<div class="grid grid-cols-3 gap-4">
@foreach($depts as $d)
<div class="bg-white rounded-xl border border-gray-200 p-5">
    <div class="flex items-center gap-3 mb-3.5">
        <div class="w-11 h-11 rounded-xl {{$d['bg']}} flex items-center justify-center text-xl">🏛️</div>
        <div>
            <div class="text-sm font-bold text-gray-900">{{$d['name']}}</div>
            <div class="text-xs text-gray-400">{{$d['id']}}</div>
        </div>
    </div>
    <div class="text-xs text-gray-500 mb-2">Head: <span class="font-semibold text-gray-900">{{$d['head']}}</span></div>
    <div class="flex items-center justify-between">
        <span class="text-sm font-bold {{$d['color']}}">{{$d['staff']}} Staff</span>
        <div class="flex gap-2">
            <a href="#" class="text-xs text-blue-600 font-semibold hover:underline">Edit</a>
            <a href="#" class="text-xs text-red-500 font-semibold hover:underline">Delete</a>
        </div>
    </div>
</div>
@endforeach
</div>
@endsection
