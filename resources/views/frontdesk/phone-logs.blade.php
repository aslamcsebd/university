@extends('layouts.academic')
@section('title', 'Phone Logs')
@section('heading', 'Phone Logs')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Log</a>
@endsection
@section('content')
@php
$logs = [
    ['id'=>'PH-001','caller'=>'<name>','phone'=>'<phone number>','type'=>'Incoming','purpose'=>'Admission Enquiry','handled_by'=>'Reception','duration'=>'5 min','date'=>'2024-01-22'],
    ['id'=>'PH-002','caller'=>'<name>','phone'=>'<phone number>','type'=>'Outgoing','purpose'=>'Fee Reminder',     'handled_by'=>'Accounts', 'duration'=>'3 min','date'=>'2024-01-22'],
    ['id'=>'PH-003','caller'=>'<name>','phone'=>'<phone number>','type'=>'Incoming','purpose'=>'Result Enquiry',   'handled_by'=>'Reception','duration'=>'4 min','date'=>'2024-01-22'],
    ['id'=>'PH-004','caller'=>'<name>','phone'=>'<phone number>','type'=>'Incoming','purpose'=>'Complaint',        'handled_by'=>'Principal','duration'=>'8 min','date'=>'2024-01-22'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-[15px]">
        <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Caller</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Phone</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Purpose</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Handled By</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Duration</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($logs as $l)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-bold text-indigo-600">{{$l['id']}}</td>
            <td class="px-4 py-3 font-semibold text-gray-900">{{$l['caller']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$l['phone']}}</td>
            <td class="px-4 py-3">
                @if($l['type'] === 'Incoming')
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{$l['type']}}</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">{{$l['type']}}</span>
                @endif
            </td>
            <td class="px-4 py-3 text-gray-500">{{$l['purpose']}}</td>
            <td class="px-4 py-3 text-gray-500">{{$l['handled_by']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$l['duration']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$l['date']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
