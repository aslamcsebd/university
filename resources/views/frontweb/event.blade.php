@extends('layouts.academic')
@section('title', 'Event — Web')
@section('heading', 'Event — Web Content')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Event</a>
@endsection
@section('content')
@php
$events = [
    ['id'=>1,'title'=>'Annual Sports Day',   'date'=>'Feb 10, 2024','category'=>'Sports',  'status'=>'Published'],
    ['id'=>2,'title'=>'Science Exhibition',  'date'=>'Feb 15, 2024','category'=>'Academic','status'=>'Published'],
    ['id'=>3,'title'=>'Cultural Fest',       'date'=>'Jan 20, 2024','category'=>'Cultural','status'=>'Published'],
    ['id'=>4,'title'=>'Alumni Meet',         'date'=>'Mar 01, 2024','category'=>'Social',  'status'=>'Draft'],
    ['id'=>5,'title'=>'Graduation Ceremony', 'date'=>'Mar 15, 2024','category'=>'Academic','status'=>'Published'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Title</th><th>Date</th><th>Category</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($events as $e)
        <tr>
            <td class="font-bold text-gray-900">{{$e['title']}}</td>
            <td class="text-gray-500 text-xs">{{$e['date']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$e['category']}}</span></td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $e['status']==='Published' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{$e['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
