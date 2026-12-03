@extends('layouts.academic')
@section('title', 'Complain Types')
@section('heading', 'Complain Types')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Type</a>
@endsection
@section('content')
@php
$items = [
    ['id'=>1,'name'=>'Academic',   'count'=>8, 'status'=>'Active'],
    ['id'=>2,'name'=>'Facility',   'count'=>5, 'status'=>'Active'],
    ['id'=>3,'name'=>'Fee',        'count'=>4, 'status'=>'Active'],
    ['id'=>4,'name'=>'Behavioral', 'count'=>3, 'status'=>'Active'],
    ['id'=>5,'name'=>'Staff',      'count'=>2, 'status'=>'Active'],
    ['id'=>6,'name'=>'Other',      'count'=>1, 'status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-[15px]">
        <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Complaint Type</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide">Complains</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="row-action-heading px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($items as $i)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-bold text-gray-900">{{$i['name']}}</td>
            <td class="px-4 py-3 text-center font-bold text-gray-900">{{$i['count']}}</td>
            <td class="px-4 py-3">
                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">{{$i['status']}}</span>
            </td>
            <td class="row-action-cell px-4 py-3">
                <div class="row-actions">
                    <x-row-action icon="edit" label="Edit" href="#" />
                    <x-row-action icon="delete" label="Delete" href="#" />
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
