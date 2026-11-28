@extends('layouts.academic')
@section('title', 'Daily Reports')
@section('heading', 'Daily Reports')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">⬇ Export</a>
@endsection
@section('content')
@php
$days = [
    ['date'=>'Jul 15','present'=>21,'absent'=>1,'late'=>1,'leave'=>1,'total'=>24],
    ['date'=>'Jul 14','present'=>22,'absent'=>1,'late'=>0,'leave'=>1,'total'=>24],
    ['date'=>'Jul 13','present'=>20,'absent'=>2,'late'=>1,'leave'=>1,'total'=>24],
    ['date'=>'Jul 12','present'=>23,'absent'=>0,'late'=>1,'leave'=>0,'total'=>24],
    ['date'=>'Jul 11','present'=>22,'absent'=>1,'late'=>0,'leave'=>1,'total'=>24],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3.5 border-b border-gray-100 flex gap-2.5">
        <input type="month" class="form-input w-44" value="2025-07">
        <select class="form-select w-48"><option>All Departments</option></select>
        <button class="btn btn-primary">Filter</button>
    </div>
    <table>
        <thead><tr><th>Date</th><th class="text-center">Total</th><th class="text-center">Present</th><th class="text-center">Absent</th><th class="text-center">Late</th><th class="text-center">Leave</th><th>Attendance %</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($days as $d)
        @php $pct=round($d['present']/$d['total']*100); @endphp
        <tr>
            <td class="font-bold">{{$d['date']}}, 2025</td>
            <td class="text-center">{{$d['total']}}</td>
            <td class="text-center font-bold text-green-600">{{$d['present']}}</td>
            <td class="text-center font-bold text-red-500">{{$d['absent']}}</td>
            <td class="text-center font-bold text-amber-500">{{$d['late']}}</td>
            <td class="text-center font-bold text-violet-600">{{$d['leave']}}</td>
            <td>
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-green-500 rounded-full" style="width:{{$pct}}%"></div></div>
                    <span class="text-xs font-bold text-green-600">{{$pct}}%</span>
                </div>
            </td>
            <td class="row-action-cell"><x-row-action icon="view" label="View" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
