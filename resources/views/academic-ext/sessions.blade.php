@extends('layouts.academic')
@section('title', 'Sessions')
@section('heading', 'Sessions')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Session</a>
@endsection
@section('content')
@php
$sessions = [
    ['id'=>'SES-001','name'=>'2025-2026','start'=>'Sep 01, 2025','end'=>'Jun 30, 2026','semesters'=>2,'status'=>'Upcoming'],
    ['id'=>'SES-002','name'=>'2024-2025','start'=>'Sep 01, 2024','end'=>'Jun 30, 2025','semesters'=>2,'status'=>'Active'],
    ['id'=>'SES-003','name'=>'2023-2024','start'=>'Sep 01, 2023','end'=>'Jun 30, 2024','semesters'=>2,'status'=>'Completed'],
    ['id'=>'SES-004','name'=>'2022-2023','start'=>'Sep 01, 2022','end'=>'Jun 30, 2023','semesters'=>2,'status'=>'Completed'],
];
@endphp
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach([['Current Session','2024-2025','📅'],['Active Semesters','2','📖'],['Total Sessions','4','🗂']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Session</th><th>Start Date</th><th>End Date</th><th>Semesters</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($sessions as $s)
        @php $colors=['Active'=>'bg-green-100 text-green-700','Upcoming'=>'bg-blue-100 text-blue-700','Completed'=>'bg-gray-100 text-gray-600']; @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$s['id']}}</td>
            <td class="font-bold text-gray-900">{{$s['name']}}</td>
            <td class="text-gray-500">{{$s['start']}}</td>
            <td class="text-gray-500">{{$s['end']}}</td>
            <td class="text-center font-bold text-gray-900">{{$s['semesters']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $colors[$s['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$s['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
