@extends('layouts.academic')
@section('title', 'Postal Exchanges')
@section('heading', 'Postal Exchanges')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Record</a>
@endsection
@section('content')
@php
$posts = [
    ['id'=>'PST-001','from'=>'University Board','to'=>'Principal',    'type'=>'Received','subject'=>'Annual Report Request','date'=>'2024-01-18','status'=>'Delivered'],
    ['id'=>'PST-002','from'=>'Principal',       'to'=>'Ministry',     'type'=>'Sent',    'subject'=>'Budget Proposal',       'date'=>'2024-01-19','status'=>'Sent'],
    ['id'=>'PST-003','from'=>'<name>',          'to'=>'Accounts Dept','type'=>'Received','subject'=>'Fee Dispute Letter',    'date'=>'2024-01-20','status'=>'Delivered'],
    ['id'=>'PST-004','from'=>'HR Dept',         'to'=>'Staff',        'type'=>'Sent',    'subject'=>'Appointment Letter',    'date'=>'2024-01-21','status'=>'Sent'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">From</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">To</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Subject</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($posts as $p)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-bold text-indigo-600">{{$p['id']}}</td>
            <td class="px-4 py-3 text-gray-500">{{$p['from']}}</td>
            <td class="px-4 py-3 text-gray-500">{{$p['to']}}</td>
            <td class="px-4 py-3">
                @if($p['type'] === 'Received')
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{$p['type']}}</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">{{$p['type']}}</span>
                @endif
            </td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$p['subject']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$p['date']}}</td>
            <td class="px-4 py-3">
                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">{{$p['status']}}</span>
            </td>
            <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                    <a href="#" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                    <a href="#" class="text-xs font-semibold text-red-500 hover:text-red-700">Delete</a>
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
