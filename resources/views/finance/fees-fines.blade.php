@extends('layouts.academic')
@section('title', 'Fees Fines')
@section('heading', 'Fees Fines')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Fine</a>
@endsection
@section('content')
@php
$fines = [
    ['id'=>1,'name'=>'Late Payment Fine',  'type'=>'Percentage','value'=>'2%/month','applicable'=>'All Fees',   'status'=>'Active'],
    ['id'=>2,'name'=>'Library Late Return','type'=>'Fixed',     'value'=>'$1/day',  'applicable'=>'Library Fee','status'=>'Active'],
    ['id'=>3,'name'=>'ID Card Loss',       'type'=>'Fixed',     'value'=>'$20',     'applicable'=>'One-time',   'status'=>'Active'],
    ['id'=>4,'name'=>'Damage Fine',        'type'=>'Fixed',     'value'=>'Variable','applicable'=>'Property',   'status'=>'Active'],
    ['id'=>5,'name'=>'Exam Absentee',      'type'=>'Fixed',     'value'=>'$50',     'applicable'=>'Exam Fee',   'status'=>'Inactive'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">#</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Name</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Value</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Applicable On</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($fines as $f)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm text-gray-500">{{$f['id']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{$f['name']}}</td>
            <td class="px-4 py-3">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{$f['type']}}</span>
            </td>
            <td class="px-4 py-3 text-sm font-bold text-red-500">{{$f['value']}}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{$f['applicable']}}</td>
            <td class="px-4 py-3">
                @if($f['status'] === 'Active')
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{$f['status']}}</span>
                @else
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">{{$f['status']}}</span>
                @endif
            </td>
            <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                    <a href="#" class="text-xs font-semibold text-blue-600 hover:text-blue-800">Edit</a>
                    <a href="#" class="text-xs font-semibold text-red-500 hover:text-red-700">Delete</a>
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
