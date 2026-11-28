@extends('layouts.academic')
@section('title', 'Exam Attendances')
@section('heading', 'Exam Attendances')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Mark Attendance</a>
@endsection
@section('content')
@php
$rows = [
    ['roll'=>'CS201-001','name'=>'Alex Johnson','seat'=>'A-01','status'=>'Present','time'=>'09:02 AM'],
    ['roll'=>'CS201-002','name'=>'Sara Ahmed',  'seat'=>'A-02','status'=>'Present','time'=>'09:05 AM'],
    ['roll'=>'CS201-003','name'=>'Ravi Kumar',  'seat'=>'A-03','status'=>'Absent', 'time'=>'—'],
    ['roll'=>'CS201-004','name'=>'Emily Clark', 'seat'=>'A-04','status'=>'Present','time'=>'09:01 AM'],
    ['roll'=>'CS201-005','name'=>'Omar Hassan', 'seat'=>'A-05','status'=>'Present','time'=>'09:08 AM'],
    ['roll'=>'CS201-006','name'=>'Priya Sharma','seat'=>'A-06','status'=>'Absent', 'time'=>'—'],
];
@endphp
<div class="bg-blue-900 rounded-xl px-6 py-4 mb-5 flex items-center justify-between">
    <div>
        <div class="text-base font-bold text-white">Data Structures — CS201</div>
        <div class="text-xs text-blue-200 mt-1">Mid-Term · Jul 18, 2025 · Hall A · 09:00 AM</div>
    </div>
    <div class="flex gap-6">
        <x-stat-card value="4" label="Present" :compact="true" />
        <x-stat-card value="2" label="Absent" :compact="true" />
    </div>
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Roll No</th><th>Name</th><th>Seat</th><th>Status</th><th>Time In</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($rows as $r)
        <tr>
            <td class="font-bold text-blue-600">{{$r['roll']}}</td>
            <td class="font-semibold text-gray-900">{{$r['name']}}</td>
            <td class="text-gray-500">{{$r['seat']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $r['status']==='Present' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$r['status']}}</span></td>
            <td class="text-gray-500">{{$r['time']}}</td>
            <td class="row-action-cell"><x-row-action icon="edit" label="Edit" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
