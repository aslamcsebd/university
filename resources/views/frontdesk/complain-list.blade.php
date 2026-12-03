@extends('layouts.academic')
@section('title', 'Complain List')
@section('heading', 'Complain List')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Complain</a>
@endsection
@section('content')
@php
$complains = [
    ['id'=>'CMP-001','name'=>'<name>','type'=>'Academic',    'source'=>'Student','subject'=>'Exam result discrepancy','date'=>'2024-01-18','status'=>'Open'],
    ['id'=>'CMP-002','name'=>'<name>','type'=>'Facility',    'source'=>'Staff',  'subject'=>'AC not working in lab',  'date'=>'2024-01-19','status'=>'In Progress'],
    ['id'=>'CMP-003','name'=>'<name>','type'=>'Fee',         'source'=>'Parent', 'subject'=>'Incorrect fee charged',  'date'=>'2024-01-20','status'=>'Resolved'],
    ['id'=>'CMP-004','name'=>'<name>','type'=>'Behavioral',  'source'=>'Student','subject'=>'Bullying incident',      'date'=>'2024-01-21','status'=>'Open'],
    ['id'=>'CMP-005','name'=>'<name>','type'=>'Academic',    'source'=>'Student','subject'=>'Teacher absence',        'date'=>'2024-01-22','status'=>'In Progress'],
];
$statusClasses = [
    'Open'        => 'bg-red-100 text-red-800',
    'In Progress' => 'bg-amber-100 text-amber-800',
    'Resolved'    => 'bg-green-100 text-green-700',
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-[15px]">
        <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Complainant</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Source</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Subject</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="row-action-heading px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($complains as $c)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-bold text-indigo-600">{{$c['id']}}</td>
            <td class="px-4 py-3 font-semibold text-gray-900">{{$c['name']}}</td>
            <td class="px-4 py-3">
                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-600">{{$c['type']}}</span>
            </td>
            <td class="px-4 py-3 text-gray-500">{{$c['source']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$c['subject']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$c['date']}}</td>
            <td class="px-4 py-3">
                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$c['status']] }}">{{$c['status']}}</span>
            </td>
            <td class="row-action-cell px-4 py-3">
                <div class="row-actions">
                    <x-row-action icon="view" label="View" href="#" />
                    <x-row-action icon="reject" label="Close" show-label href="#" />
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
