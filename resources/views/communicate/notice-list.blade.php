@extends('layouts.academic')
@section('title', 'Notice List')
@section('heading', 'Notice List')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Notice</a>
@endsection
@section('content')
@php
$notices = [
    ['id'=>'NTC-001','title'=>'Semester Exam Schedule', 'category'=>'Exam',    'audience'=>'All Students','date'=>'2024-01-20','status'=>'Published'],
    ['id'=>'NTC-002','title'=>'Fee Payment Deadline',   'category'=>'Finance', 'audience'=>'All Students','date'=>'2024-01-18','status'=>'Published'],
    ['id'=>'NTC-003','title'=>'Staff Meeting',          'category'=>'General', 'audience'=>'All Staff',   'date'=>'2024-01-22','status'=>'Published'],
    ['id'=>'NTC-004','title'=>'Library Closure Notice', 'category'=>'Library', 'audience'=>'Everyone',    'date'=>'2024-01-23','status'=>'Draft'],
    ['id'=>'NTC-005','title'=>'Sports Day Registration','category'=>'Events',  'audience'=>'All Students','date'=>'2024-01-24','status'=>'Published'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Audience</th><th>Date</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($notices as $n)
        <tr>
            <td class="font-bold text-blue-600">{{$n['id']}}</td>
            <td class="font-semibold text-gray-900">{{$n['title']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$n['category']}}</span></td>
            <td class="text-gray-500">{{$n['audience']}}</td>
            <td class="text-gray-500 text-xs">{{$n['date']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $n['status']==='Published' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{$n['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
