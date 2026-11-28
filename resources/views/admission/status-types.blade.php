@extends('layouts.academic')
@section('title', 'Status Types')
@section('heading', 'Status Types')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Status</a>
@endsection
@section('content')
@php
$statuses = [
    ['id'=>1,'name'=>'Active',    'color'=>'#10b981','desc'=>'Currently enrolled and attending','students'=>312],
    ['id'=>2,'name'=>'Inactive',  'color'=>'#94a3b8','desc'=>'Not currently attending','students'=>24],
    ['id'=>3,'name'=>'Graduated', 'color'=>'#6366f1','desc'=>'Completed the program','students'=>187],
    ['id'=>4,'name'=>'Suspended', 'color'=>'#ef4444','desc'=>'Temporarily suspended','students'=>8],
    ['id'=>5,'name'=>'Withdrawn', 'color'=>'#f59e0b','desc'=>'Voluntarily withdrawn','students'=>15],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Status Name</th><th>Description</th><th>Students</th><th>Color</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($statuses as $s)
        <tr>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold" style="background:{{$s['color']}}22;color:{{$s['color']}}">{{$s['name']}}</span></td>
            <td class="text-gray-500 text-xs">{{$s['desc']}}</td>
            <td class="font-bold text-gray-900 text-center">{{$s['students']}}</td>
            <td><div class="w-6 h-6 rounded-md" style="background:{{$s['color']}}"></div></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
