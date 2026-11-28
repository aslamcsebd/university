@extends('layouts.academic')
@section('title', 'Visit Purposes')
@section('heading', 'Visit Purposes')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Purpose</a>
@endsection
@section('content')
@php
$purposes = [
    ['id'=>1,'name'=>'Meeting',    'description'=>'Official meetings',               'count'=>24,'status'=>'Active'],
    ['id'=>2,'name'=>'Enquiry',    'description'=>'Admission or general enquiry',    'count'=>18,'status'=>'Active'],
    ['id'=>3,'name'=>'Delivery',   'description'=>'Package or document delivery',    'count'=>12,'status'=>'Active'],
    ['id'=>4,'name'=>'Interview',  'description'=>'Job or admission interview',      'count'=>8, 'status'=>'Active'],
    ['id'=>5,'name'=>'Maintenance','description'=>'Repair or maintenance work',      'count'=>5, 'status'=>'Active'],
    ['id'=>6,'name'=>'Other',      'description'=>'Miscellaneous visits',            'count'=>3, 'status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Name</th><th>Description</th><th>Visits</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($purposes as $p)
        <tr>
            <td class="text-gray-400">{{$p['id']}}</td>
            <td class="font-bold text-gray-900">{{$p['name']}}</td>
            <td class="text-gray-500 text-xs">{{$p['description']}}</td>
            <td class="text-center font-bold text-gray-900">{{$p['count']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">{{$p['status']}}</span></td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
