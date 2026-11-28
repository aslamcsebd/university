@extends('layouts.academic')
@section('title', 'Certificate Templates')
@section('heading', 'Certificate Templates')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Template</a>
@endsection
@section('content')
@php
$templates = [
    ['id'=>1,'name'=>'Degree Certificate',      'type'=>'Degree',       'last_used'=>'2024-01-15','status'=>'Active'],
    ['id'=>2,'name'=>'Provisional Certificate', 'type'=>'Provisional',  'last_used'=>'2024-01-10','status'=>'Active'],
    ['id'=>3,'name'=>'Migration Certificate',   'type'=>'Migration',    'last_used'=>'2024-01-10','status'=>'Active'],
    ['id'=>4,'name'=>'Merit Certificate',       'type'=>'Merit',        'last_used'=>'2023-12-20','status'=>'Active'],
    ['id'=>5,'name'=>'Participation Certificate','type'=>'Participation','last_used'=>'2023-11-15','status'=>'Inactive'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Name</th><th>Type</th><th>Last Used</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($templates as $t)
        <tr>
            <td class="text-gray-400">{{$t['id']}}</td>
            <td class="font-bold text-gray-900">{{$t['name']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$t['type']}}</span></td>
            <td class="text-gray-500 text-xs">{{$t['last_used']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $t['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$t['status']}}</span></td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
