@extends('layouts.academic')
@section('title', 'Event List')
@section('heading', 'Event List')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Event</a>
@endsection
@section('content')
@php
$events = [
    ['id'=>'EVT-001','title'=>'Annual Sports Day',   'category'=>'Sports',   'date'=>'2024-02-10','venue'=>'Sports Ground',  'organizer'=>'Sports Dept', 'status'=>'Upcoming'],
    ['id'=>'EVT-002','title'=>'Science Exhibition',  'category'=>'Academic', 'date'=>'2024-02-15','venue'=>'Main Hall',      'organizer'=>'Science Dept','status'=>'Upcoming'],
    ['id'=>'EVT-003','title'=>'Cultural Fest',       'category'=>'Cultural', 'date'=>'2024-01-20','venue'=>'Auditorium',     'organizer'=>'Student Union','status'=>'Completed'],
    ['id'=>'EVT-004','title'=>'Alumni Meet',         'category'=>'Social',   'date'=>'2024-03-01','venue'=>'Conference Hall','organizer'=>'Admin',       'status'=>'Upcoming'],
    ['id'=>'EVT-005','title'=>'Graduation Ceremony', 'category'=>'Academic', 'date'=>'2024-03-15','venue'=>'Auditorium',     'organizer'=>'Principal',   'status'=>'Upcoming'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Date</th><th>Venue</th><th>Organizer</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($events as $e)
        @php $colors=['Upcoming'=>'bg-blue-100 text-blue-700','Completed'=>'bg-green-100 text-green-700','Cancelled'=>'bg-red-100 text-red-700']; @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$e['id']}}</td>
            <td class="font-semibold text-gray-900">{{$e['title']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$e['category']}}</span></td>
            <td class="text-gray-500 text-xs">{{$e['date']}}</td>
            <td class="text-gray-500">{{$e['venue']}}</td>
            <td class="text-gray-500">{{$e['organizer']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $colors[$e['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$e['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
