@extends('layouts.academic')
@section('title', 'States / Provinces')
@section('heading', 'States / Provinces')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add State</a>
@endsection
@section('content')
@php
$states = [
    ['id'=>1,'name'=>'California',  'code'=>'CA','country'=>'USA','districts'=>58, 'status'=>'Active'],
    ['id'=>2,'name'=>'New York',    'code'=>'NY','country'=>'USA','districts'=>62, 'status'=>'Active'],
    ['id'=>3,'name'=>'Texas',       'code'=>'TX','country'=>'USA','districts'=>254,'status'=>'Active'],
    ['id'=>4,'name'=>'Florida',     'code'=>'FL','country'=>'USA','districts'=>67, 'status'=>'Active'],
    ['id'=>5,'name'=>'Illinois',    'code'=>'IL','country'=>'USA','districts'=>102,'status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Name</th><th>Code</th><th>Country</th><th>Districts</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($states as $s)
        <tr>
            <td class="text-gray-400">{{$s['id']}}</td>
            <td class="font-bold text-gray-900">{{$s['name']}}</td>
            <td class="font-bold text-blue-600">{{$s['code']}}</td>
            <td class="text-gray-500">{{$s['country']}}</td>
            <td class="text-center font-bold text-gray-900">{{$s['districts']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">{{$s['status']}}</span></td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
