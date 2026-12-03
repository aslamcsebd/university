@extends('layouts.academic')
@section('title', 'Visitor Logs')
@section('heading', 'Visitor Logs')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Visitor</a>
@endsection
@section('content')
@php
$visitors = [
    ['id'=>'VIS-001','name'=>'<name>','purpose'=>'Meeting','host'=>'Mr. Adams',  'in'=>'09:15','out'=>'10:30','date'=>'2024-01-22','status'=>'Left'],
    ['id'=>'VIS-002','name'=>'<name>','purpose'=>'Enquiry','host'=>'Reception',  'in'=>'10:00','out'=>'—',    'date'=>'2024-01-22','status'=>'Inside'],
    ['id'=>'VIS-003','name'=>'<name>','purpose'=>'Delivery','host'=>'Admin',     'in'=>'11:20','out'=>'11:35','date'=>'2024-01-22','status'=>'Left'],
    ['id'=>'VIS-004','name'=>'<name>','purpose'=>'Interview','host'=>'HR Dept',  'in'=>'14:00','out'=>'15:00','date'=>'2024-01-22','status'=>'Left'],
    ['id'=>'VIS-005','name'=>'<name>','purpose'=>'Meeting','host'=>'Principal',  'in'=>'15:30','out'=>'—',    'date'=>'2024-01-22','status'=>'Inside'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-[15px]">
        <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Visitor</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Purpose</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Host</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">In</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Out</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($visitors as $v)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-bold text-indigo-600">{{$v['id']}}</td>
            <td class="px-4 py-3 font-semibold text-gray-900">{{$v['name']}}</td>
            <td class="px-4 py-3 text-gray-500">{{$v['purpose']}}</td>
            <td class="px-4 py-3 text-gray-500">{{$v['host']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$v['in']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$v['out']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$v['date']}}</td>
            <td class="px-4 py-3">
                @if($v['status'] === 'Inside')
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{$v['status']}}</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">{{$v['status']}}</span>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
