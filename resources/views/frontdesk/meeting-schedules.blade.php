@extends('layouts.academic')
@section('title', 'Meeting Schedules')
@section('heading', 'Meeting Schedules')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Schedule Meeting</a>
@endsection
@section('content')
@php
$meetings = [
    ['id'=>'MTG-001','title'=>'Faculty Review',      'type'=>'Internal','organizer'=>'Principal',  'attendees'=>12,'date'=>'2024-01-25','time'=>'10:00 AM','venue'=>'Board Room','status'=>'Scheduled'],
    ['id'=>'MTG-002','title'=>'Parent-Teacher Meet',  'type'=>'External','organizer'=>'Dean',       'attendees'=>80,'date'=>'2024-01-27','time'=>'09:00 AM','venue'=>'Auditorium','status'=>'Scheduled'],
    ['id'=>'MTG-003','title'=>'Budget Planning',      'type'=>'Internal','organizer'=>'Finance Head','attendees'=>6, 'date'=>'2024-01-23','time'=>'02:00 PM','venue'=>'Conf Room 1','status'=>'Completed'],
    ['id'=>'MTG-004','title'=>'Accreditation Review', 'type'=>'External','organizer'=>'Principal',  'attendees'=>15,'date'=>'2024-02-05','time'=>'11:00 AM','venue'=>'Board Room','status'=>'Scheduled'],
];
$statusClasses = [
    'Scheduled' => 'bg-blue-100 text-blue-800',
    'Completed' => 'bg-green-100 text-green-700',
    'Cancelled' => 'bg-red-100 text-red-800',
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-[15px]">
        <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Title</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Organizer</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide">Attendees</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Time</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Venue</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($meetings as $m)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-bold text-indigo-600">{{$m['id']}}</td>
            <td class="px-4 py-3 font-semibold text-gray-900">{{$m['title']}}</td>
            <td class="px-4 py-3">
                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-600">{{$m['type']}}</span>
            </td>
            <td class="px-4 py-3 text-gray-500">{{$m['organizer']}}</td>
            <td class="px-4 py-3 text-center font-bold text-gray-900">{{$m['attendees']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$m['date']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$m['time']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$m['venue']}}</td>
            <td class="px-4 py-3">
                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$m['status']] }}">{{$m['status']}}</span>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
