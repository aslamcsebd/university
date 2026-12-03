@extends('layouts.academic')
@section('title', 'Districts / Cities')
@section('heading', 'Districts / Cities')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add District</a>
@endsection
@section('content')
@php
$districts = [
    ['id'=>1,'name'=>'Los Angeles',   'state'=>'California','zip'=>'90001','status'=>'Active'],
    ['id'=>2,'name'=>'San Francisco', 'state'=>'California','zip'=>'94102','status'=>'Active'],
    ['id'=>3,'name'=>'New York City', 'state'=>'New York',  'zip'=>'10001','status'=>'Active'],
    ['id'=>4,'name'=>'Buffalo',       'state'=>'New York',  'zip'=>'14201','status'=>'Active'],
    ['id'=>5,'name'=>'Houston',       'state'=>'Texas',     'zip'=>'77001','status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>District / City</th><th>State</th><th>ZIP</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($districts as $d)
        <tr>
            <td class="font-bold text-gray-900">{{$d['name']}}</td>
            <td class="text-gray-500">{{$d['state']}}</td>
            <td class="text-gray-500">{{$d['zip']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">{{$d['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
