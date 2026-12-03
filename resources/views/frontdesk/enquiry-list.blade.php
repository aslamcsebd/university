@extends('layouts.academic')
@section('title', 'Enquiry List')
@section('heading', 'Enquiry List')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Enquiry</a>
@endsection
@section('content')
@php
$enquiries = [
    ['id'=>'ENQ-001','name'=>'<name>','phone'=>'<phone number>','source'=>'Walk-in',  'course'=>'B.Sc CS', 'date'=>'2024-01-20','status'=>'New'],
    ['id'=>'ENQ-002','name'=>'<name>','phone'=>'<phone number>','source'=>'Website',  'course'=>'MBA',     'date'=>'2024-01-21','status'=>'Followed Up'],
    ['id'=>'ENQ-003','name'=>'<name>','phone'=>'<phone number>','source'=>'Referral', 'course'=>'B.Com',   'date'=>'2024-01-21','status'=>'New'],
    ['id'=>'ENQ-004','name'=>'<name>','phone'=>'<phone number>','source'=>'Phone',    'course'=>'B.A Eng', 'date'=>'2024-01-22','status'=>'Converted'],
    ['id'=>'ENQ-005','name'=>'<name>','phone'=>'<phone number>','source'=>'Walk-in',  'course'=>'B.Sc CS', 'date'=>'2024-01-22','status'=>'New'],
];
$statusClasses = [
    'New'         => 'bg-blue-100 text-blue-800',
    'Followed Up' => 'bg-amber-100 text-amber-800',
    'Converted'   => 'bg-green-100 text-green-700',
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-[15px]">
        <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Enquirer</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Phone</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Source</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Course</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="row-action-heading px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($enquiries as $e)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-bold text-indigo-600">{{$e['id']}}</td>
            <td class="px-4 py-3 font-semibold text-gray-900">{{$e['name']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$e['phone']}}</td>
            <td class="px-4 py-3 text-gray-500">{{$e['source']}}</td>
            <td class="px-4 py-3 text-gray-500">{{$e['course']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$e['date']}}</td>
            <td class="px-4 py-3">
                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$e['status']] }}">{{$e['status']}}</span>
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
