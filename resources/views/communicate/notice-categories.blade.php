@extends('layouts.academic')
@section('title', 'Notice Categories')
@section('heading', 'Notice Categories')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Category</a>
@endsection
@section('content')
@php
$cats = [
    ['id'=>1,'name'=>'Exam',    'description'=>'Exam schedules and results','count'=>8, 'status'=>'Active'],
    ['id'=>2,'name'=>'Finance', 'description'=>'Fee and payment notices',   'count'=>5, 'status'=>'Active'],
    ['id'=>3,'name'=>'General', 'description'=>'General announcements',     'count'=>12,'status'=>'Active'],
    ['id'=>4,'name'=>'Library', 'description'=>'Library related notices',   'count'=>3, 'status'=>'Active'],
    ['id'=>5,'name'=>'Events',  'description'=>'Events and activities',     'count'=>6, 'status'=>'Active'],
    ['id'=>6,'name'=>'Holiday', 'description'=>'Holiday announcements',     'count'=>4, 'status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Name</th><th>Description</th><th>Notices</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($cats as $c)
        <tr>
            <td class="text-gray-400">{{$c['id']}}</td>
            <td class="font-bold text-gray-900">{{$c['name']}}</td>
            <td class="text-gray-500 text-xs">{{$c['description']}}</td>
            <td class="text-center font-bold text-gray-900">{{$c['count']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">{{$c['status']}}</span></td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
